<?php

namespace App\Filament\Resources\FacebookPosts\Pages;

use App\Filament\Resources\FacebookPosts\FacebookPostResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFacebookPost extends EditRecord
{
    protected static string $resource = FacebookPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
