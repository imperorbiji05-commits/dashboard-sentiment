<?php

namespace App\Filament\Resources\FacebookPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FacebookPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('post_url')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('post_title'),
                TextInput::make('post_category'),
                DateTimePicker::make('post_date'),
            ]);
    }
}
