<?php

namespace App\Filament\Resources\Lecturers\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Text;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;

class LecturersInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Card::make()
                    ->schema([
                        Text::make('nidn')
                            ->label('NIDN')
                            ->disabled(), // Disable the input to just display it
                        Text::make('gelar')
                            ->label('Gelar')
                            ->disabled(), // Disable the input to just display it
                        Text::make('phone')
                            ->label('Phone')
                            ->disabled(), // Disable the input to just display it
                        Text::make('alamat')
                            ->label('Address')
                            ->disabled(), // Disable the input to just display it
                        Text::make('program.name')
                            ->label('Program')
                            ->disabled()
                            ->getStateUsing(fn($record) => $record->program->name ?? 'N/A'), // Get related Program's name safely
                        Text::make('user.name')
                            ->label('Lecturer Name')
                            ->disabled()
                            ->getStateUsing(fn($record) => $record->user->name ?? 'N/A'), // Get related User's name safely
                    ]),
            ]);
    }
}
