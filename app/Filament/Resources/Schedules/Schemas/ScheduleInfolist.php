<?php

namespace App\Filament\Resources\Schedules\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ScheduleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('course_id')
                    ->numeric(),
                TextEntry::make('semester'),
                TextEntry::make('lecturer_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('room_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('day')
                    ->badge(),
TextEntry::make('start_time')
    ->label('Mulai')
    ->formatStateUsing(fn ($state) =>
        \Carbon\Carbon::parse($state)->locale('id')->translatedFormat('d F Y H:i')
    ),

TextEntry::make('end_time')
    ->label('Selesai')
    ->formatStateUsing(fn ($state) =>
        \Carbon\Carbon::parse($state)->locale('id')->translatedFormat('d F Y H:i')
    ),

                TextEntry::make('type')
                    ->badge(),
                TextEntry::make('pertemuan_total')
                    ->numeric(),
                TextEntry::make('kapasitas')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('academic_year')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
