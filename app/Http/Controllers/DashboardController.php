<?php

namespace App\Http\Controllers;

use App\Models\Comment;

class DashboardController extends Controller
{
    public function index()
    {
        $comments = Comment::all();

        return view('dashboard', [
            'total' => $comments->count(),
            'positive' => $comments
                ->where('sentiment', 'positive')->count(),
            'neutral' => $comments
                ->where('sentiment', 'neutral')->count(),
            'negative' => $comments
                ->where('sentiment', 'negative')->count(),
            'unlabelled' => $comments
                ->whereNull('sentiment')->count(),
            'categoryCounts' => $comments
                ->whereNotNull('post_category')
                ->groupBy('post_category')
                ->map->count(),
        ]);
    }
}
