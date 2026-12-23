<?php

namespace App\Filament\Widgets;

use App\Models\Comment;
use Filament\Widgets\ChartWidget;

class SentimentDoughnut extends ChartWidget
{
    protected ?string $heading = 'Overall sentiment';

    protected ?string $description = 'Distribution of imported comment sentiments';

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Comments',
                    'data' => [
                        Comment::where('sentiment', 'positive')->count(),
                        Comment::where('sentiment', 'neutral')->count(),
                        Comment::where('sentiment', 'negative')->count(),
                        Comment::whereNull('sentiment')->count(),
                    ],
                    'backgroundColor' => [
                        '#f59e0b',
                        '#9ca3af',
                        '#dc2626',
                        '#d1d5db',
                    ],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => ['Positive', 'Neutral', 'Negative', 'Unlabelled'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '68%',
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
