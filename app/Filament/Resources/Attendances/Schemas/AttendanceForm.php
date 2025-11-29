<?php

namespace App\Filament\Resources\Attendances\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('schedule_id')
                    ->label('ID Jadwal')
                    ->required()
                    ->numeric(),

                TextInput::make('meeting_number')
                    ->label('Pertemuan Ke-')
                    ->default(1)
                    ->numeric()
                    ->required(),

                TextInput::make('student_id')
                    ->label('ID Mahasiswa')
                    ->numeric()
                    ->required(),

                Select::make('status')
                    ->label('Status Kehadiran')
                    ->options([
                        'H' => 'Hadir',
                        'I' => 'Izin',
                        'A' => 'Alpa',
                    ])
                    ->default('A')
                    ->required(),

                TextInput::make('point')
                    ->label('Poin')
                    ->numeric()
                    ->default(0)
                    ->required(),

                DateTimePicker::make('recorded_at')
                    ->label('Dicatat Pada'),

                TextInput::make('recorded_by')
                    ->label('Dicatat Oleh')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
