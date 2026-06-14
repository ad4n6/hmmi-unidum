<?php

namespace App\Filament\Resources\KategoriKaryaIlmiahResource\Pages;

use App\Filament\Resources\KategoriKaryaIlmiahResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKategoriKaryaIlmiahs extends ListRecords
{
    protected static string $resource = KategoriKaryaIlmiahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
