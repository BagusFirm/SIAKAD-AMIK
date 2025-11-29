<?php

namespace App\Filament\Resources\AcademicLetters\Pages;

use App\Filament\Resources\AcademicLetters\AcademicLetterResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CreateAcademicLetter extends CreateRecord
{
    protected static string $resource = AcademicLetterResource::class;

    /**
     * Modify data before insert
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default values not coming from form
        $data['requested_by'] = Auth::id();
        $data['status'] = 'Pending'; // default status
        $data['approved_by'] = null;
        $data['approved_at'] = null;

        return $data;
    }

    /**
     * After record created
     */
    protected function afterCreate(): void
    {
        Notification::make()
            ->title('Pengajuan Surat Akademik berhasil dibuat!')
            ->success()
            ->send();
    }

    /**
     * Redirect to view page after create
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }
}
