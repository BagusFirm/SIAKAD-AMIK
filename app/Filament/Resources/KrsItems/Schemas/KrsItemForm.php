<?php

namespace App\Filament\Resources\KrsItems\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KrsItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('krs_id')
                    ->required()
                    ->numeric(),
                TextInput::make('course_id')
                    ->required()
                    ->numeric(),
                TextInput::make('lecturer_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('kelas')
                    ->default(null),
                TextInput::make('sks')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
