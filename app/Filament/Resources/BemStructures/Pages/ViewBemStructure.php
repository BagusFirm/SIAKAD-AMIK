<?php

namespace App\Filament\Resources\BemStructures\Pages;

use App\Filament\Resources\BemStructures\BemStructureResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBemStructure extends ViewRecord
{
    protected static string $resource = BemStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
