<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacebookImportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

Route::get('/', function () {
    return view('homepage');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/import/facebook', [FacebookImportController::class, 'index'])
        ->name('import.facebook');
    Route::post('/import/facebook/preview', [FacebookImportController::class, 'preview'])
        ->name('import.facebook.preview');
    Route::post('/import/facebook/save', [FacebookImportController::class, 'save'])
        ->name('import.facebook.save');

    Route::get('/comments', [CommentController::class, 'index'])
        ->name('comments.index');
    Route::post('/comments/{comment}/sentiment', [CommentController::class, 'updateSentiment'])
        ->name('comments.sentiment');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
    Route::delete('/comments', [CommentController::class, 'destroyAll'])
        ->name('comments.destroy-all');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
