<?php

namespace App\Filament\Resources\AcademicLetters\Pages;

use App\Filament\Resources\AcademicLetters\AcademicLetterResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAcademicLetter extends ViewRecord
{
    protected static string $resource = AcademicLetterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
