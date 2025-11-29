<?php

namespace App\Filament\Resources\Theses\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ThesisInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('student_id')
                    ->numeric(),
                TextEntry::make('judul')
                    ->placeholder('-'),
                TextEntry::make('supervisor_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('catatan')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('file_proposal')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('approved_by_dosen_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('approved_by_dosen')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('approved_by_admin_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('approved_by_admin')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
