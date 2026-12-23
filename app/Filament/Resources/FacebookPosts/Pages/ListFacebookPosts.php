<?php

namespace App\Filament\Resources\FacebookPosts\Pages;

use App\Filament\Resources\FacebookPosts\FacebookPostResource;
use App\Models\FacebookPost;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListFacebookPosts extends ListRecords
{
    protected static string $resource = FacebookPostResource::class;

    protected ?string $heading = 'Imported Posts';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('deleteAllPosts')
                ->label('Delete All Posts')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Delete all imported posts and comments?')
                ->modalDescription('This action cannot be undone.')
                ->action(function () {
                    FacebookPost::all()->each(fn (FacebookPost $post) => $post->delete());
                })
                ->visible(fn (): bool => FacebookPost::query()->exists()),
        ];
    }
}
