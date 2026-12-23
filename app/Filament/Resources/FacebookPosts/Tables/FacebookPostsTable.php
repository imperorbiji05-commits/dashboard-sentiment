<?php

namespace App\Filament\Resources\FacebookPosts\Tables;

use App\Filament\Resources\FacebookPosts\FacebookPostResource;
use App\Models\FacebookPost;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FacebookPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('row_number')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('post_title')
                    ->label('Post title')
                    ->searchable()
                    ->wrap()
                    ->limit(80)
                    ->tooltip(fn (FacebookPost $record): ?string => $record->post_title),
                TextColumn::make('post_category')
                    ->label('Category')
                    ->badge()
                    ->color('warning')
                    ->searchable(),
                TextColumn::make('comments_count')
                    ->label('Comments')
                    ->counts('comments')
                    ->sortable(),
                TextColumn::make('positive_count')
                    ->label('Positive')
                    ->getStateUsing(fn (FacebookPost $record): int => $record->comments()->where('sentiment', 'positive')->count())
                    ->badge()
                    ->color('success'),
                TextColumn::make('negative_count')
                    ->label('Negative')
                    ->getStateUsing(fn (FacebookPost $record): int => $record->comments()->where('sentiment', 'negative')->count())
                    ->badge()
                    ->color('danger'),
                TextColumn::make('neutral_count')
                    ->label('Neutral')
                    ->getStateUsing(fn (FacebookPost $record): int => $record->comments()->where('sentiment', 'neutral')->count())
                    ->badge()
                    ->color('gray'),
                TextColumn::make('post_date')
                    ->label('Date')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                TextColumn::make('post_url')
                    ->label('Original post')
                    ->getStateUsing(fn (): string => 'Open')
                    ->url(fn (FacebookPost $record): ?string => $record->post_url)
                    ->openUrlInNewTab()
                    ->badge()
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('warning')
                    ->formatStateUsing(fn (): string => 'Open')
                    ->tooltip('Open the original Facebook post'),
            ])
            ->recordUrl(fn (FacebookPost $record): string =>
                FacebookPostResource::getUrl('comments', ['record' => $record])
            )
            ->recordActions([
                DeleteAction::make()->requiresConfirmation(),
            ])
            ->striped()
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
