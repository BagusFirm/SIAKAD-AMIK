<?php

namespace App\Filament\Resources\Alumnis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AlumniInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('student_id')
                    ->numeric(),
                TextEntry::make('tahun_lulus')
                    ->placeholder('-'),
                TextEntry::make('ipk')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('judul_ta')
                    ->placeholder('-'),
                TextEntry::make('status_pekerjaan')
                    ->placeholder('-'),
                TextEntry::make('catatan')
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
