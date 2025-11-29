<?php

namespace App\Filament\Resources\Grades\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GradeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('course_id')
                    ->required()
                    ->numeric(),
                TextInput::make('semester')
                    ->required(),
                TextInput::make('uts')
                    ->numeric()
                    ->default(null),
                TextInput::make('uas')
                    ->numeric()
                    ->default(null),
                TextInput::make('tugas')
                    ->numeric()
                    ->default(null),
                TextInput::make('absensi_percent')
                    ->numeric()
                    ->default(null),
                TextInput::make('final_score')
                    ->numeric()
                    ->default(null),
                TextInput::make('grade')
                    ->default(null),
                TextInput::make('recorded_by')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
