<?php

namespace App\Filament\Pengurus\Resources\KaryaIlmiahResource\Pages;

use App\Filament\Pengurus\Resources\KaryaIlmiahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKaryaIlmiah extends EditRecord
{
    protected static string $resource = KaryaIlmiahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
