<?php

namespace App\Filament\Resources\Theses\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ThesisForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('judul')
                    ->default(null),
                TextInput::make('supervisor_id')
                    ->numeric()
                    ->default(null),
                Select::make('status')
                    ->options([
            'pengajuan' => 'Pengajuan',
            'dosen_setuju' => 'Dosen setuju',
            'admin_validasi' => 'Admin validasi',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
        ])
                    ->default('pengajuan')
                    ->required(),
                Textarea::make('catatan')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('file_proposal')
                    ->default(null),
                DateTimePicker::make('approved_by_dosen_at'),
                TextInput::make('approved_by_dosen')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('approved_by_admin_at'),
                TextInput::make('approved_by_admin')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
