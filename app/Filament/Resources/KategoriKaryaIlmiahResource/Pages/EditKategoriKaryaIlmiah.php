<?php

namespace App\Filament\Resources\KategoriKaryaIlmiahResource\Pages;

use App\Filament\Resources\KategoriKaryaIlmiahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKategoriKaryaIlmiah extends EditRecord
{
    protected static string $resource = KategoriKaryaIlmiahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
