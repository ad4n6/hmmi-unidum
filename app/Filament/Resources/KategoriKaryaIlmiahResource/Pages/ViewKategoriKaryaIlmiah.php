<?php

namespace App\Filament\Resources\KategoriKaryaIlmiahResource\Pages;

use App\Filament\Resources\KategoriKaryaIlmiahResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKategoriKaryaIlmiah extends ViewRecord
{
    protected static string $resource = KategoriKaryaIlmiahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
