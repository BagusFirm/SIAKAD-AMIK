<?php

namespace App\Filament\Resources\AcademicLetters;

use App\Filament\Resources\AcademicLetters\Pages\CreateAcademicLetter;
use App\Filament\Resources\AcademicLetters\Pages\EditAcademicLetter;
use App\Filament\Resources\AcademicLetters\Pages\ListAcademicLetters;
use App\Filament\Resources\AcademicLetters\Pages\ViewAcademicLetter;
use App\Filament\Resources\AcademicLetters\Schemas\AcademicLetterForm;
use App\Filament\Resources\AcademicLetters\Schemas\AcademicLetterInfolist;
use App\Filament\Resources\AcademicLetters\Tables\AcademicLettersTable;
use App\Models\AcademicLetter;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicLetterResource extends Resource
{
    protected static ?string $model = AcademicLetter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Surat Akademik';
    protected static UnitEnum|string|null $navigationGroup = 'Akademik';
    protected static ?string $recordTitleAttribute = 'jenis_surat';     

    public static function form(Schema $schema): Schema
    {
        return AcademicLetterForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicLetterInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicLettersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicLetters::route('/'),
            'create' => CreateAcademicLetter::route('/create'),
            'view' => ViewAcademicLetter::route('/{record}'),
            'edit' => EditAcademicLetter::route('/{record}/edit'),
        ];
    }
}
