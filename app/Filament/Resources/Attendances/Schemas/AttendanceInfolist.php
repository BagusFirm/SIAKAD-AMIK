<?php

namespace App\Filament\Resources\Attendances\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AttendanceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('schedule_id')
                    ->label('ID Jadwal')
                    ->numeric(),

                TextEntry::make('meeting_number')
                    ->label('Pertemuan Ke')
                    ->numeric(),

                TextEntry::make('student_id')
                    ->label('ID Mahasiswa')
                    ->numeric(),

                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'H' => 'success',
                        'I' => 'warning',
                        'A' => 'danger',
                        default => 'gray',
                    }),

                TextEntry::make('point')
                    ->label('Poin')
                    ->numeric(),

                TextEntry::make('recorded_at')
                    ->label('Dicatat Pada')
                    ->dateTime()
                    ->placeholder('-'),

                TextEntry::make('recorded_by')
                    ->label('Dicatat Oleh')
                    ->numeric()
                    ->placeholder('-'),

                TextEntry::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->placeholder('-'),

                TextEntry::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
