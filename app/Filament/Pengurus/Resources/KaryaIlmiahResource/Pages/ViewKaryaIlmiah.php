<?php

namespace App\Filament\Pengurus\Resources\KaryaIlmiahResource\Pages;

use App\Filament\Pengurus\Resources\KaryaIlmiahResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKaryaIlmiah extends ViewRecord
{
    protected static string $resource = KaryaIlmiahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
