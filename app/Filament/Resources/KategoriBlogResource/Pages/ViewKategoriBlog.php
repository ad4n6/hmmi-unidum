<?php

namespace App\Filament\Resources\KategoriBlogResource\Pages;

use App\Filament\Resources\KategoriBlogResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKategoriBlog extends ViewRecord
{
    protected static string $resource = KategoriBlogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
