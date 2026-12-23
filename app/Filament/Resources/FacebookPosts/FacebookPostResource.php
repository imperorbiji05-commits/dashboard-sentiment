<?php

namespace App\Filament\Resources\FacebookPosts;

use App\Filament\Resources\FacebookPosts\Pages\ListFacebookPosts;
use App\Filament\Resources\FacebookPosts\Pages\ManagePostComments;
use App\Filament\Resources\FacebookPosts\Tables\FacebookPostsTable;
use App\Models\FacebookPost;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FacebookPostResource extends Resource
{
    protected static ?string $model = FacebookPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $navigationLabel = 'Imported Posts';

    protected static ?int $navigationSort = 3;

    protected static ?string $pluralModelLabel = 'Imported Posts';

    protected static ?string $recordTitleAttribute = 'post_title';

    public static function table(Table $table): Table
    {
        return FacebookPostsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFacebookPosts::route('/'),
            'comments' => ManagePostComments::route('/{record}/comments'),
        ];
    }
}
