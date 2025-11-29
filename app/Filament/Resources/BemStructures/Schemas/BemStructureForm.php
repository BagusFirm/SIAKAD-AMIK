<?php

namespace App\Filament\Resources\BemStructures\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BemStructureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_period')
                    ->label('Nama Periode')
                    ->placeholder('Contoh: 2024/2025')
                    ->required(),

                DatePicker::make('periode_mulai')
                    ->label('Periode Mulai')
                    ->required(),

                DatePicker::make('periode_selesai')
                    ->label('Periode Selesai')
                    ->required(),

                Select::make('ketua_user_id')
                    ->label('Ketua BEM')
                    ->relationship('ketua', 'name') // asumsi relasi ketua() -> belongsTo User
                    ->searchable()
                    ->preload()
                    ->required(),

                Textarea::make('anggota')
                    ->label('Daftar Anggota')
                    ->placeholder('Isi daftar anggota BEM')
                    ->columnSpanFull(),
            ]);
    }
}
