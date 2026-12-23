<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $query = Comment::query();

        if ($request->filled('sentiment')) {
            $sentiment = $request->string('sentiment')->toString();
            $query->where(
                $sentiment === 'unlabelled' ? 'sentiment' : 'sentiment',
                $sentiment === 'unlabelled' ? null : $sentiment
            );
        }

        if ($request->filled('category')) {
            $query->where('post_category', $request->string('category')->toString());
        }

        return view('comments-index', [
            'comments' => $query->latest('id')->paginate(20)->withQueryString(),
            'categories' => FacebookImportController::CATEGORIES,
        ]);
    }

    public function updateSentiment(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'sentiment' => ['required', 'in:positive,neutral,negative'],
        ]);

        $comment->update([
            'sentiment' => $validated['sentiment'],
            'labelled_at' => CarbonImmutable::now('UTC'),
        ]);

        return back()->with('comment_message', 'Sentiment label saved.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('comment_message', 'Comment deleted successfully.');
    }

    public function destroyAll()
    {
        $deleted = Comment::query()->delete();

        return redirect()->route('comments.index')
            ->with('comment_message', "{$deleted} comments deleted successfully.");
    }
}
