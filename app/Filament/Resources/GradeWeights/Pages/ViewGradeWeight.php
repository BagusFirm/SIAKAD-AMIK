<?php

namespace App\Filament\Resources\GradeWeights\Pages;

use App\Filament\Resources\GradeWeights\GradeWeightResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGradeWeight extends ViewRecord
{
    protected static string $resource = GradeWeightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
