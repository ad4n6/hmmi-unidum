<?php

namespace App\Filament\Pengurus\Resources\UserResource\Pages;

use App\Filament\Pengurus\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
