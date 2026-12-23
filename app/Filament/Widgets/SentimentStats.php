<?php

namespace App\Filament\Widgets;

use App\Models\Comment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SentimentStats extends StatsOverviewWidget
{
    protected ?string $heading = 'Public Feedback Overview';

    protected int | string | array $columnSpan = 'full';

    protected function getColumns(): int|array|null
    {
        return 5;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total comments', Comment::count())
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('warning'),
            Stat::make('Positive', Comment::where('sentiment', 'positive')->count())
                ->icon('heroicon-o-face-smile')
                ->color('success'),
            Stat::make('Neutral', Comment::where('sentiment', 'neutral')->count())
                ->icon('heroicon-o-minus-circle')
                ->color('gray'),
            Stat::make('Negative', Comment::where('sentiment', 'negative')->count())
                ->icon('heroicon-o-face-frown')
                ->color('danger'),
            Stat::make('Unlabelled', Comment::whereNull('sentiment')->count())
                ->icon('heroicon-o-question-mark-circle')
                ->color('info'),
        ];
    }
}
