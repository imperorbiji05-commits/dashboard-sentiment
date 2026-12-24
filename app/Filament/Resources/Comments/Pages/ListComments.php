<?php

namespace App\Filament\Resources\Comments\Pages;

use App\Filament\Resources\Comments\CommentResource;
use App\Models\Comment;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListComments extends ListRecords
{
    protected static string $resource = CommentResource::class;

    protected ?string $heading = 'Imported Comments';

    public function getHeaderWidgets(): array
    {
        return [];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('deleteAll')
                ->label('Delete All Comments')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Delete all imported comments?')
                ->modalDescription('This action cannot be undone.')
                ->action(fn () => Comment::query()->delete())
                ->visible(fn (): bool => Comment::query()->exists()),
        ];
    }
}
