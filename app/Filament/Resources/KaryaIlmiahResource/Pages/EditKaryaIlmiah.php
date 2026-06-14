<?php

namespace App\Filament\Resources\KaryaIlmiahResource\Pages;

use App\Filament\Resources\KaryaIlmiahResource;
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
