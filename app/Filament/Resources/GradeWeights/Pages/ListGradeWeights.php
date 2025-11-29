<?php

namespace App\Filament\Resources\GradeWeights\Pages;

use App\Filament\Resources\GradeWeights\GradeWeightResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGradeWeights extends ListRecords
{
    protected static string $resource = GradeWeightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
