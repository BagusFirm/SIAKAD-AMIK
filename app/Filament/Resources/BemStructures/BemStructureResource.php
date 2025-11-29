<?php

namespace App\Filament\Resources\BemStructures;

use App\Filament\Resources\BemStructures\Pages\CreateBemStructure;
use App\Filament\Resources\BemStructures\Pages\EditBemStructure;
use App\Filament\Resources\BemStructures\Pages\ListBemStructures;
use App\Filament\Resources\BemStructures\Pages\ViewBemStructure;
use App\Filament\Resources\BemStructures\Schemas\BemStructureForm;
use App\Filament\Resources\BemStructures\Schemas\BemStructureInfolist;
use App\Filament\Resources\BemStructures\Tables\BemStructuresTable;
use App\Models\BemStructure;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use BackedEnum;
use UnitEnum;

class BemStructureResource extends Resource
{
    protected static ?string $model = BemStructure::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;
    protected static ?string $navigationLabel = 'Struktur BEM';
    protected static UnitEnum|string|null $navigationGroup = 'Kemahasiswaan';
    protected static ?string $modelLabel = 'Struktur BEM';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BemStructureForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BemStructureInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BemStructuresTable::configure($table);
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
            'index' => ListBemStructures::route('/'),
            'create' => CreateBemStructure::route('/create'),
            'view' => ViewBemStructure::route('/{record}'),
            'edit' => EditBemStructure::route('/{record}/edit'),
        ];
    }
}
