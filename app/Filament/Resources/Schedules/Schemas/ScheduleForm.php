<?php

namespace App\Filament\Resources\Schedules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('course_id')
                    ->required()
                    ->numeric(),
                TextInput::make('semester')
                    ->required(),
                TextInput::make('lecturer_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('room_id')
                    ->numeric()
                    ->default(null),
                Select::make('day')
                    ->options([
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            'minggu' => 'Minggu',
        ])
                    ->required(),
                DateTimePicker::make('start_time')
                    ->label('Tanggal & Jam Mulai')
                    ->helperText('Contoh: 2025-11-26 09:00')
                    ->required(),
                DateTimePicker::make('end_time')
                    ->label('Tanggal & Jam Selesai')
                    ->helperText('Contoh: 2025-11-26 11:00')
                    ->required(),
                Select::make('type')
                    ->options(['kuliah' => 'Kuliah', 'uts' => 'Uts', 'uas' => 'Uas', 'sp' => 'Sp'])
                    ->default('kuliah')
                    ->required(),
                TextInput::make('pertemuan_total')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('kapasitas')
                    ->numeric()
                    ->default(null),
                TextInput::make('academic_year')
                    ->default(null),
            ]);
    }
}
