<?php

namespace App\Filament\Pages;

use App\Http\Controllers\FacebookImportController;
use App\Models\Comment;
use App\Services\FeedbackInsightAnalyzer;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class PublicStyleDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Public Feedback Dashboard';

    protected static ?string $slug = 'dashboard';

    protected string $view = 'filament.pages.public-style-dashboard';

    public int $total = 0;
    public int $positive = 0;
    public int $neutral = 0;
    public int $negative = 0;
    public int $unlabelled = 0;
    public array $categoryCounts = [];
    public string $aiAnalysis = '';
    public bool $aiConfigured = false;

    public function mount(): void
    {
        $comments = Comment::query();

        $this->total = (clone $comments)->count();
        $this->positive = (clone $comments)->where('sentiment', 'positive')->count();
        $this->neutral = (clone $comments)->where('sentiment', 'neutral')->count();
        $this->negative = (clone $comments)->where('sentiment', 'negative')->count();
        $this->unlabelled = (clone $comments)->whereNull('sentiment')->count();

        foreach (FacebookImportController::CATEGORIES as $category) {
            $categoryComments = (clone $comments)->where('post_category', $category);
            $total = (clone $categoryComments)->count();

            if ($total === 0) {
                continue;
            }

            $this->categoryCounts[$category] = [
                'total' => $total,
                'positive' => (clone $categoryComments)->where('sentiment', 'positive')->count(),
                'neutral' => (clone $categoryComments)->where('sentiment', 'neutral')->count(),
                'negative' => (clone $categoryComments)->where('sentiment', 'negative')->count(),
            ];
        }

        $this->aiConfigured = trim((string) config('services.gemini.api_key')) !== '';
        $this->aiAnalysis = app(FeedbackInsightAnalyzer::class)->analyze([
            'total' => $this->total,
            'positive' => $this->positive,
            'neutral' => $this->neutral,
            'negative' => $this->negative,
            'unlabelled' => $this->unlabelled,
            'categories' => $this->categoryCounts,
        ]);
    }
}
