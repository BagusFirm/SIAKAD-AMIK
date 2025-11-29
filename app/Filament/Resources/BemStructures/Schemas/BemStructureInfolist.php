<?php

namespace App\Filament\Resources\BemStructures\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BemStructureInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_period')
                    ->placeholder('-'),
                TextEntry::make('periode_mulai')
                    ->placeholder('-'),
                TextEntry::make('periode_selesai')
                    ->placeholder('-'),
                TextEntry::make('ketua_user_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('anggota')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
