<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nim')
                    ->required(),
                TextInput::make('program_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('angkatan')
                    ->numeric()
                    ->default(null),
                TextInput::make('ipk')
                    ->numeric()
                    ->default(null),
                Select::make('status')
                    ->options([
            'aktif' => 'Aktif',
            'cuti' => 'Cuti',
            'lulus' => 'Lulus',
            'alumni' => 'Alumni',
            'nonaktif' => 'Nonaktif',
        ])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
