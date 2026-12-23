<?php

namespace App\Services;

use App\Http\Controllers\FacebookImportController;
use App\Models\Comment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class FeedbackInsightAnalyzer
{
    public function analyze(array $metrics): string
    {
        $cacheKey = 'dashboard-ai-insight:' . md5(json_encode($metrics));

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($metrics) {
            $apiKey = trim((string) config('services.gemini.api_key'));

            if ($apiKey !== '') {
                try {
                    $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
                    $timeout = (int) config('services.gemini.timeout', 20);
                    $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

                    $response = Http::timeout($timeout)
                        ->acceptJson()
                        ->post($endpoint, [
                            'contents' => [
                                [
                                    'role' => 'user',
                                    'parts' => [
                                        [
                                            'text' => $this->buildPrompt($metrics),
                                        ],
                                    ],
                                ],
                            ],
                            'generationConfig' => [
                                'temperature' => 0.3,
                                'maxOutputTokens' => 500,
                            ],
                        ]);

                    if ($response->successful()) {
                        $text = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));

                        if ($text !== '') {
                            return $text;
                        }
                    }
                } catch (\Throwable) {
                    // Use the local summary if Gemini is unavailable.
                }
            }

            return $this->buildFallbackSummary($metrics);
        });
    }

    private function buildPrompt(array $metrics): string
    {
        $summary = json_encode($metrics, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return <<<PROMPT
You are a public feedback data analyst for a state government.
Read the following data and respond in clear, concise, professional English.

Provide:
1. An overview of the overall situation.
2. The dominant sentiment and what it indicates.
3. The category that may need the most attention.
4. Three recommended actions.

Use only 3-5 sentences. Do not promise outcomes or mention numbers or facts that are not present in the data.

Data:
{$summary}
PROMPT;
    }

    private function buildFallbackSummary(array $metrics): string
    {
        $total = (int) ($metrics['total'] ?? 0);

        if ($total === 0) {
            return 'There is no feedback data to analyse yet. Import Facebook comments to generate a sentiment summary and recommended actions.';
        }

        $positive = (int) ($metrics['positive'] ?? 0);
        $neutral = (int) ($metrics['neutral'] ?? 0);
        $negative = (int) ($metrics['negative'] ?? 0);

        $largest = [
            'positive' => $positive,
            'neutral' => $neutral,
            'negative' => $negative,
        ];
        arsort($largest);
        $dominant = array_key_first($largest);
        $dominantPercent = round($largest[$dominant] / $total * 100);

        $categoryList = $metrics['categories'] ?? [];
        $highestCategory = null;
        $highestCategoryCount = -1;

        foreach ($categoryList as $category => $counts) {
            $count = (int) ($counts['total'] ?? 0);
            if ($count > $highestCategoryCount) {
                $highestCategory = $category;
                $highestCategoryCount = $count;
            }
        }

        $dominantLabel = ucfirst($dominant);
        $categoryText = $highestCategory ? "The \"{$highestCategory}\" category has {$highestCategoryCount} comments." : 'No category has enough data for analysis.';

        return "Out of {$total} comments, {$dominantLabel} sentiment is dominant at {$dominantPercent}%. {$categoryText} The authorities should review the negative trends, respond more quickly to the main category concerns, and monitor feedback changes after actions are introduced.";
    }
}
