<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacebookImportController;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

Route::view('/', 'homepage')->name('home');

Route::get('/dashboard', function () {
    $comments = Comment::query();

    return view('dashboard', [
        'total' => (clone $comments)->count(),
        'positive' => (clone $comments)->where('sentiment', 'positive')->count(),
        'neutral' => (clone $comments)->where('sentiment', 'neutral')->count(),
        'negative' => (clone $comments)->where('sentiment', 'negative')->count(),
        'unlabelled' => (clone $comments)->whereNull('sentiment')->count(),
        'categoryCounts' => (clone $comments)
            ->whereNotNull('post_category')
            ->get()
            ->groupBy('post_category')
            ->map(fn ($items) => [
                'total' => $items->count(),
                'positive' => $items->where('sentiment', 'positive')->count(),
                'neutral' => $items->where('sentiment', 'neutral')->count(),
                'negative' => $items->where('sentiment', 'negative')->count(),
            ]),
    ]);
})->name('dashboard');
Route::redirect('/login', '/admin/login')->name('login');
Route::redirect('/import/facebook', '/admin/facebook-import')->name('import.facebook');
Route::redirect('/comments', '/admin/comments')->name('comments.index');

Route::post('/login', fn () => redirect('/admin/login'))->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::post('/import/facebook/preview', [FacebookImportController::class, 'preview'])
        ->name('import.facebook.preview');
    Route::post('/import/facebook/save', [FacebookImportController::class, 'save'])
        ->name('import.facebook.save');

    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});
