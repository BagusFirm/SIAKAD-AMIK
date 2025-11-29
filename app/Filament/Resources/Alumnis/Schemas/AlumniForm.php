<?php

namespace App\Filament\Resources\Alumnis\Schemas;

use App\Models\Student;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AlumniForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')
                    ->label('Alumni')
                    ->relationship('student.user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nim')
                    ->label('NIM')
                    ->disabled()
                    ->dehydrated(false)
                    ->afterStateHydrated(function ($state, callable $set, $record) {
                        if ($record?->student?->nim) {
                            $set('nim', $record->student->nim);
                        }
                    }),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->afterStateHydrated(function ($state, callable $set, $record) {
                        if ($record?->student?->user?->email) {
                            $set('email', $record->student->user->email);
                        }
                    })
                    ->dehydrateStateUsing(fn ($state, $record) =>
                        $record?->student?->user->update(['email' => $state])),

                TextInput::make('phone')
                    ->label('No HP')
                    ->nullable(),

                Textarea::make('address')
                    ->label('Alamat')
                    ->columnSpanFull(),

                TextInput::make('tahun_lulus')
                    ->label('Tahun Lulus')
                    ->numeric()
                    ->required(),

                TextInput::make('ipk')
                    ->label('IPK')
                    ->numeric()
                    ->maxValue(4.00)
                    ->step('0.01'),

                TextInput::make('judul_ta')
                    ->label('Judul TA')
                    ->columnSpanFull(),

                TextInput::make('status_pekerjaan')
                    ->label('Status Pekerjaan')
                    ->columnSpanFull(),

                Textarea::make('catatan')
                    ->label('Catatan Tambahan')
                    ->columnSpanFull(),
            ]);
    }
}
