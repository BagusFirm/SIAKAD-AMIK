<?php

namespace App\Filament\Resources\GradeWeights\Pages;

use App\Filament\Resources\GradeWeights\GradeWeightResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditGradeWeight extends EditRecord
{
    protected static string $resource = GradeWeightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
