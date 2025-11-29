<?php

namespace App\Filament\Resources\KrsItems\Pages;

use App\Filament\Resources\KrsItems\KrsItemResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKrsItem extends EditRecord
{
    protected static string $resource = KrsItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
