<?php

namespace App\Filament\Resources\KrsItems\Pages;

use App\Filament\Resources\KrsItems\KrsItemResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKrsItem extends ViewRecord
{
    protected static string $resource = KrsItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
