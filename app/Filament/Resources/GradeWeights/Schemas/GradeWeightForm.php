<?php

namespace App\Filament\Resources\GradeWeights\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GradeWeightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->default('default'),
                TextInput::make('uas')
                    ->required()
                    ->numeric()
                    ->default(40.0),
                TextInput::make('uts')
                    ->required()
                    ->numeric()
                    ->default(30.0),
                TextInput::make('tugas')
                    ->required()
                    ->numeric()
                    ->default(10.0),
                TextInput::make('absensi')
                    ->required()
                    ->numeric()
                    ->default(20.0),
                TextInput::make('created_by')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
