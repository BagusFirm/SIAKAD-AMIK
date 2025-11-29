<?php

namespace App\Filament\Resources\AcademicLetters\Pages;

use App\Filament\Resources\AcademicLetters\AcademicLetterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicLetters extends ListRecords
{
    protected static string $resource = AcademicLetterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
