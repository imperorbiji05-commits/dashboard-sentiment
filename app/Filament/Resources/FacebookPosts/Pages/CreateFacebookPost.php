<?php

namespace App\Filament\Resources\FacebookPosts\Pages;

use App\Filament\Resources\FacebookPosts\FacebookPostResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFacebookPost extends CreateRecord
{
    protected static string $resource = FacebookPostResource::class;
}
