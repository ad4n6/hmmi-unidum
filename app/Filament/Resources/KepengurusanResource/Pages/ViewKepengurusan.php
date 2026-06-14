<?php

namespace App\Filament\Resources\KepengurusanResource\Pages;

use App\Filament\Resources\KepengurusanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKepengurusan extends ViewRecord
{
    protected static string $resource = KepengurusanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
