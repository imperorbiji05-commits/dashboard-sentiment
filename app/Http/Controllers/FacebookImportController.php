<?php

namespace App\Http\Controllers;

use App\Services\SentimentAnalyzer;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FacebookImportController extends Controller
{
    public const CATEGORIES = [
        'Flood Response',
        'Water Supply',
        'Waste Management',
        'Digital Availability & Response Time',
    ];

    public function index()
    {
        return redirect('/admin/facebook-import');
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
            'post_category' => ['sometimes', 'in:' . implode(',', self::CATEGORIES)],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->withErrors(['csv_file' => 'The CSV file could not be opened.']);
        }

        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = str_contains($firstLine, ';') && ! str_contains($firstLine, ',') ? ';' : ',';
        $header = fgetcsv($handle, 0, $delimiter);

        if (! is_array($header) || $header === []) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'The CSV file is empty.']);
        }

        $header = array_map(function ($name) {
            $name = preg_replace('/^\xEF\xBB\xBF/', '', (string) $name);
            return Str::of($name)->trim()->snake()->toString();
        }, $header);

        $rows = [];
        $errors = [];
        $seenIds = [];
        $lineNumber = 1;

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $lineNumber++;
            if (count(array_filter($data, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $record = array_combine($header, array_pad($data, count($header), ''));
            if ($record === false) {
                $errors[] = "Row {$lineNumber}: CSV fields could not be read.";
                continue;
            }

            $facebookCommentId = $this->valueFromAliases($record, [
                'facebook_comment_id', 'comment_id', 'comment_id_facebook', 'commentid',
            ]);
            $postUrl = $this->valueFromAliases($record, [
                'post_url', 'post_url_facebook', 'posturl', 'facebook_url', 'url',
            ]);
            $postTitle = $this->valueFromAliases($record, [
                'post_title', 'posttitle', 'title',
            ]);
            $commentText = $this->valueFromAliases($record, [
                'comment_text', 'commenttext', 'text', 'message',
            ]);
            $commentDate = $this->valueFromAliases($record, [
                'comment_date', 'commentdate', 'timestamp', 'date', 'created_at',
            ]);
            $sentiment = app(SentimentAnalyzer::class)->classify($commentText);
            $category = app(SentimentAnalyzer::class)->classifyCategory($commentText);

            $rowErrors = [];
            if ($facebookCommentId === '') {
                $rowErrors[] = 'Missing Facebook comment ID.';
            }
            if ($commentText === '') {
                $rowErrors[] = 'Missing comment text.';
            }
            if ($postUrl === '') {
                $rowErrors[] = 'Missing source post URL.';
            }

            $postTitle = mb_substr($postTitle, 0, 255);

            $utcDate = null;
            if ($commentDate !== '') {
                try {
                    $utcDate = CarbonImmutable::parse($commentDate)->utc()->toIso8601String();
                } catch (\Throwable) {
                    $rowErrors[] = 'Invalid comment date.';
                }
            }

            $duplicate = false;
            if ($facebookCommentId !== '') {
                $duplicate = isset($seenIds[$facebookCommentId])
                    || DB::table('comments')->where('facebook_comment_id', $facebookCommentId)->exists();
                $seenIds[$facebookCommentId] = true;
            }

            if ($duplicate) {
                $rowErrors[] = 'Duplicate Facebook comment ID will be skipped.';
            }

            $rows[] = [
                'line_number' => $lineNumber,
                'facebook_comment_id' => $facebookCommentId,
                'post_url' => $postUrl,
                'post_title' => $postTitle,
                'comment_text' => $commentText,
                'comment_date' => $utcDate,
                'post_category' => $category,
                'sentiment' => $sentiment,
                'auto_sentiment' => $sentiment,
                'duplicate' => $duplicate,
                'rejected' => $facebookCommentId === '' || $commentText === '' || $postUrl === '',
                'errors' => $rowErrors,
            ];

            if ($rowErrors !== []) {
                $errors[] = "Row {$lineNumber}: " . implode(' ', $rowErrors);
            }
        }

        fclose($handle);

        session([
            'facebook_preview_rows' => $rows,
            'facebook_preview_errors' => $errors,
        ]);

        return redirect('/admin/facebook-import');
    }

    public function save(Request $request)
    {
        $rows = $request->input('rows', []);
        if ($rows === []) {
            return back()->withErrors(['csv_file' => 'Preview a CSV file before saving.']);
        }

        $saved = 0;
        $duplicates = 0;
        $rejected = 0;

        DB::transaction(function () use ($rows, &$saved, &$duplicates, &$rejected) {
            $insert = DB::connection()->getPdo()->prepare(
                'INSERT INTO comments (
                    facebook_comment_id, facebook_post_id, post_url, post_title, comment_text,
                    comment_date, post_category, sentiment, labelled_at,
                    created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );

            foreach ($rows as $row) {
                $facebookCommentId = trim((string) ($row['facebook_comment_id'] ?? ''));
                $postUrl = trim((string) ($row['post_url'] ?? ''));
                $commentText = trim((string) ($row['comment_text'] ?? ''));

                if ($facebookCommentId === '' || $commentText === '' || $postUrl === '') {
                    $rejected++;
                    continue;
                }

                $exists = DB::table('comments')
                    ->where('facebook_comment_id', $facebookCommentId)
                    ->exists();
                if ($exists) {
                    $duplicates++;
                    continue;
                }

                $postCategory = trim((string) ($row['post_category'] ?? ''));
                if (! in_array($postCategory, self::CATEGORIES, true)) {
                    $postCategory = app(SentimentAnalyzer::class)->classifyCategory($commentText);
                }

                $autoSentiment = strtolower(trim((string) ($row['auto_sentiment'] ?? '')));
                $submittedSentiment = strtolower(trim((string) ($row['sentiment'] ?? '')));
                $sentiment = in_array($autoSentiment, ['positive', 'neutral', 'negative'], true)
                    && in_array($submittedSentiment, ['positive', 'neutral', 'negative'], true)
                        ? $submittedSentiment
                        : app(SentimentAnalyzer::class)->classify($commentText);


                $commentDate = null;
                if (! empty($row['comment_date'])) {
                    try {
                        $commentDate = CarbonImmutable::parse($row['comment_date'])->utc()->toDateTimeString();
                    } catch (\Throwable) {
                        $rejected++;
                        continue;
                    }
                }

                $postTitle = mb_substr(trim((string) ($row['post_title'] ?? '')), 0, 255) ?: null;
                $postDate = $commentDate ? CarbonImmutable::parse($commentDate) : CarbonImmutable::now('UTC');
                $facebookPost = DB::table('facebook_posts')->where('post_url', $postUrl)->first();

                if ($facebookPost) {
                    $facebookPostId = $facebookPost->id;
                } else {
                    $facebookPostId = DB::table('facebook_posts')->insertGetId([
                        'post_url' => $postUrl,
                        'post_title' => $postTitle,
                        'post_category' => $postCategory,
                        'post_date' => $postDate->toDateTimeString(),
                        'created_at' => CarbonImmutable::now('UTC')->toDateTimeString(),
                        'updated_at' => CarbonImmutable::now('UTC')->toDateTimeString(),
                    ]);
                }

                $now = CarbonImmutable::now('UTC')->toDateTimeString();
                $labelledAt = $sentiment ? $now : null;

                $insert->execute([
                    $facebookCommentId,
                    $facebookPostId,
                    $postUrl,
                    $postTitle,
                    $commentText,
                    $commentDate,
                    $postCategory,
                    $sentiment,
                    $labelledAt,
                    $now,
                    $now,
                ]);
                $saved++;
            }
        });

        session()->forget(['facebook_preview_rows', 'facebook_preview_errors']);

        return redirect('/admin/facebook-import')->with(
            'facebook_saved_message',
            "{$saved} comments added, {$duplicates} duplicates skipped, {$rejected} rows rejected."
        );
    }

    private function valueFromAliases(array $record, array $aliases): string
    {
        foreach ($aliases as $alias) {
            if (array_key_exists($alias, $record)) {
                return trim((string) $record[$alias]);
            }
        }

        return '';
    }
}
