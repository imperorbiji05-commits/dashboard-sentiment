<?php

namespace App\Filament\Widgets;

use App\Http\Controllers\FacebookImportController;
use App\Models\Comment;
use Filament\Widgets\ChartWidget;

class CategorySentimentBar extends ChartWidget
{
    protected ?string $heading = 'Sentiment by post category';

    protected ?string $description = 'Comment sentiment grouped by category';

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 2,
    ];

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $categories = FacebookImportController::CATEGORIES;

        return [
            'datasets' => [
                [
                    'label' => 'Positive',
                    'data' => array_map(
                        fn (string $category): int => Comment::where('post_category', $category)->where('sentiment', 'positive')->count(),
                        $categories,
                    ),
                    'backgroundColor' => '#f59e0b',
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Neutral',
                    'data' => array_map(
                        fn (string $category): int => Comment::where('post_category', $category)->where('sentiment', 'neutral')->count(),
                        $categories,
                    ),
                    'backgroundColor' => '#9ca3af',
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Negative',
                    'data' => array_map(
                        fn (string $category): int => Comment::where('post_category', $category)->where('sentiment', 'negative')->count(),
                        $categories,
                    ),
                    'backgroundColor' => '#dc2626',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $categories,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'scales' => [
                'x' => [
                    'stacked' => true,
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'stacked' => true,
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
