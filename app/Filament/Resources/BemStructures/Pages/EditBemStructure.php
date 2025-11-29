<?php

namespace App\Filament\Resources\BemStructures\Pages;

use App\Filament\Resources\BemStructures\BemStructureResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBemStructure extends EditRecord
{
    protected static string $resource = BemStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
