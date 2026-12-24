<?php

namespace App\Filament\Resources\Comments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Carbon\CarbonImmutable;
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
                    ->rowIndex()
                    ->width('52px')
                    ->alignCenter(),
                TextColumn::make('comment_text')
                    ->label('Comment')
                    ->searchable()
                    ->wrap()
                    ->limit(120)
                    ->tooltip(fn ($record): ?string => $record->comment_text)
                    ->width('32%'),
                TextColumn::make('post_title')
                    ->label('Post title')
                    ->searchable()
                    ->wrap()
                    ->limit(80)
                    ->tooltip(fn ($record): ?string => $record->post_title)
                    ->width('18%'),
                SelectColumn::make('post_category')
                    ->label('Category')
                    ->searchable()
                    ->options([
                        'Flood Response' => 'Flood Response',
                        'Water Supply' => 'Water Supply',
                        'Waste Management' => 'Waste Management',
                        'Digital Availability & Response Time' => 'Digital Availability & Response Time',
                    ])
                    ->native(false)
                    ->selectablePlaceholder(false)
                    ->extraInputAttributes(['class' => 'rounded-lg'])
                    ->width('180px'),
                SelectColumn::make('sentiment')
                    ->label('Sentiment')
                    ->options([
                        'positive' => 'Positive',
                        'neutral' => 'Neutral',
                        'negative' => 'Negative',
                    ])
                    ->native(false)
                    ->selectablePlaceholder(false)
                    ->extraInputAttributes(['class' => 'rounded-lg'])
                    ->width('130px')
                    ->updateStateUsing(function ($record, ?string $state) {
                        if (! in_array($state, ['positive', 'neutral', 'negative'], true)) {
                            return;
                        }

                        $record->update([
                            'sentiment' => $state,
                            'labelled_at' => CarbonImmutable::now('UTC'),
                        ]);
                    }),
                TextColumn::make('comment_date')
                    ->label('Comment date (UTC)')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->width('150px'),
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
                    ->tooltip('Open the original Facebook comment')
                    ->width('130px')
                    ->alignCenter(),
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
