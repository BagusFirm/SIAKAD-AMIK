<?php

namespace App\Filament\Resources\BemStructures\Pages;

use App\Filament\Resources\BemStructures\BemStructureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBemStructures extends ListRecords
{
    protected static string $resource = BemStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
