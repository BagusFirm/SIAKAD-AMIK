<?php

namespace App\Filament\Resources\Rooms\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode')
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                TextInput::make('kapasitas')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('tipe')
                    ->options([
            'kelas' => 'Kelas',
            'lab' => 'Lab',
            'auditorium' => 'Auditorium',
            'studio' => 'Studio',
            'lainnya' => 'Lainnya',
        ])
                    ->default('kelas')
                    ->required(),
                TextInput::make('lokasi')
                    ->default(null),
                Textarea::make('fasilitas')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
