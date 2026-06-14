<?php

namespace App\Filament\Resources\KaryaIlmiahResource\Pages;

use App\Filament\Resources\KaryaIlmiahResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKaryaIlmiahs extends ListRecords
{
    protected static string $resource = KaryaIlmiahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
