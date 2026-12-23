<?php

namespace App\Filament\Resources\Comments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('row_number')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('comment_text')
                    ->label('Comment')
                    ->searchable()
                    ->wrap()
                    ->limit(120)
                    ->tooltip(fn ($record): ?string => $record->comment_text),
                TextColumn::make('post_title')
                    ->label('Post title')
                    ->searchable()
                    ->wrap()
                    ->limit(80)
                    ->tooltip(fn ($record): ?string => $record->post_title),
                TextColumn::make('post_category')
                    ->label('Category')
                    ->searchable()
                    ->badge()
                    ->color('warning'),
                TextColumn::make('sentiment')
                    ->label('Sentiment')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'positive' => 'success',
                        'negative' => 'danger',
                        'neutral' => 'gray',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : 'Unlabelled')
                    ->sortable(),
                TextColumn::make('comment_date')
                    ->label('Comment date (UTC)')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                TextColumn::make('comment_url')
                    ->label('Origin Comment')
                    ->getStateUsing(fn (): string => 'Open')
                    ->url(fn ($record): ?string => $record->post_url
                        ? $record->post_url . (str_contains($record->post_url, '?') ? '&' : '?') . 'comment_id=' . $record->facebook_comment_id
                        : null)
                    ->openUrlInNewTab()
                    ->badge()
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('warning')
                    ->formatStateUsing(fn (): string => 'Open')
                    ->tooltip('Open the original Facebook comment'),
            ])
            ->filters([
                SelectFilter::make('sentiment')
                    ->options([
                        'positive' => 'Positive',
                        'neutral' => 'Neutral',
                        'negative' => 'Negative',
                    ]),
                SelectFilter::make('post_category')
                    ->label('Post category')
                    ->options([
                        'Flood Response' => 'Flood Response',
                        'Water Supply' => 'Water Supply',
                        'Waste Management' => 'Waste Management',
                        'Digital Availability & Response Time' => 'Digital Availability & Response Time',
                    ]),
            ])
            ->recordActions([
                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->striped()
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
