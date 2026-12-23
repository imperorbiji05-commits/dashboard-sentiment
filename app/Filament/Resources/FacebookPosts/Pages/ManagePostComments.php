<?php

namespace App\Filament\Resources\FacebookPosts\Pages;

use App\Filament\Resources\Comments\Tables\CommentsTable;
use App\Filament\Resources\FacebookPosts\FacebookPostResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;

class ManagePostComments extends ManageRelatedRecords
{
    protected static string $resource = FacebookPostResource::class;

    protected static string $relationship = 'comments';

    protected static ?string $title = 'Post Comments';

    public function table(Table $table): Table
    {
        return CommentsTable::configure($table);
    }

    public function getHeading(): string
    {
        return $this->getRecord()->post_title ?: 'Facebook Post';
    }
}
