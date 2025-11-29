<?php

namespace App\Filament\Resources\Theses;

use App\Filament\Resources\Theses\Pages\CreateThesis;
use App\Filament\Resources\Theses\Pages\EditThesis;
use App\Filament\Resources\Theses\Pages\ListTheses;
use App\Filament\Resources\Theses\Pages\ViewThesis;
use App\Filament\Resources\Theses\Schemas\ThesisForm;
use App\Filament\Resources\Theses\Schemas\ThesisInfolist;
use App\Filament\Resources\Theses\Tables\ThesesTable;
use App\Models\Thesis;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ThesisResource extends Resource
{
    protected static ?string $model = Thesis::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Tugas Akhir / Skripsi';
    protected static UnitEnum|string|null $navigationGroup = 'Akademik';

    protected static ?string $recordTitleAttribute = 'title'; // menampilkan judul TA sebagai title record

    public static function form(Schema $schema): Schema
    {
        return ThesisForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ThesisInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ThesesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTheses::route('/'),
            'create' => CreateThesis::route('/create'),
            'view' => ViewThesis::route('/{record}'),
            'edit' => EditThesis::route('/{record}/edit'),
        ];
    }
}
