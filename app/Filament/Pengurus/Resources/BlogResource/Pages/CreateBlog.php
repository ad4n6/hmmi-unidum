<?php

namespace App\Filament\Pengurus\Resources\BlogResource\Pages;

use App\Filament\Pengurus\Resources\BlogResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBlog extends CreateRecord
{
    protected static string $resource = BlogResource::class;
}
