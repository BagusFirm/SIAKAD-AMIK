<?php

namespace App\Filament\Resources\Grades\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class GradeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('student_id')
                    ->numeric(),
                TextEntry::make('course_id')
                    ->numeric(),
                TextEntry::make('semester'),
                TextEntry::make('uts')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('uas')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('tugas')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('absensi_percent')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('final_score')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('grade')
                    ->placeholder('-'),
                TextEntry::make('recorded_by')
                    ->numeric()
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
