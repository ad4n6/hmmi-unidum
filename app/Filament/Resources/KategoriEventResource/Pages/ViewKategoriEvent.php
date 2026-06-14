<?php

namespace App\Filament\Resources\KategoriEventResource\Pages;

use App\Filament\Resources\KategoriEventResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKategoriEvent extends ViewRecord
{
    protected static string $resource = KategoriEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
