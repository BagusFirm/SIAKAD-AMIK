<?php

namespace App\Filament\Resources\Lecturers\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\TrashedFilter;

class LecturersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nidn')
                    ->label('NIDN')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Lecturer Name')
                    ->sortable()
                    ->searchable()
                    ->getStateUsing(fn($record) => $record->user->name ?? 'N/A'),
                TextColumn::make('gelar')
                    ->label('Gelar')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('program.name')
                    ->label('Program')
                    ->sortable()
                    ->searchable()
                    ->getStateUsing(fn($record) => $record->program->nama ?? 'N/A'), // Safely get the program name
                TextColumn::make('phone')
                    ->label('Phone')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('alamat')
                    ->label('Address')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
