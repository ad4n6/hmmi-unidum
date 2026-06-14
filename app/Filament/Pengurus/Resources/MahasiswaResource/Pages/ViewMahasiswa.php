<?php

namespace App\Filament\Pengurus\Resources\MahasiswaResource\Pages;

use App\Filament\Pengurus\Resources\MahasiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMahasiswa extends ViewRecord
{
    protected static string $resource = MahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
