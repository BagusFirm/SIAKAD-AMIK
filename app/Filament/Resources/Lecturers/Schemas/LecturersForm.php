<?php

namespace App\Filament\Resources\Lecturers\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\BelongsToSelect;

class LecturersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // NIDN Input Field
                TextInput::make('nidn')
                    ->label('NIDN')
                    ->required() // Makes the field required
                    ->maxLength(20) // You can adjust the maxLength based on your validation rules
                    ->placeholder('Enter NIDN'),

                // Gelar (Academic Title) Input Field
                TextInput::make('gelar')
                    ->label('Gelar')
                    ->required()
                    ->maxLength(50)
                    ->placeholder('Enter Gelar'),

                // Phone Number Input Field
                TextInput::make('phone')
                    ->label('Phone')
                    ->required()
                    ->maxLength(15)
                    ->placeholder('Enter Phone Number'),

                // Address Textarea Field
                Textarea::make('alamat')
                    ->label('Address')
                    ->required()
                    ->placeholder('Enter Address')
                    ->rows(3), // Adjust the number of rows as needed

                // Program Select Field (BelongsTo Relationship)
                BelongsToSelect::make('program_id')
                    ->label('Program')
                    ->relationship('program', 'name') // Assuming `program` is the related model with a `name` field
                    ->required() // Makes this field required
                    ->searchable() // Allows searching within the select options
                    ->placeholder('Select Program'),

                // User Select Field (BelongsTo Relationship)
                BelongsToSelect::make('user_id')
                    ->label('Lecturer Name')
                    ->relationship('user', 'name') // Assuming `user` is the related model with a `name` field
                    ->required()
                    ->searchable()
                    ->placeholder('Select Lecturer Name'),
            ]);
    }
}
