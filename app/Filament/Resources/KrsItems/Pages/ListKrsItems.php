<?php

namespace App\Filament\Resources\KrsItems\Pages;

use App\Filament\Resources\KrsItems\KrsItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKrsItems extends ListRecords
{
    protected static string $resource = KrsItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
