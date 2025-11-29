<?php

namespace App\Filament\Resources\KrsItems;

use App\Filament\Resources\KrsItems\Pages\CreateKrsItem;
use App\Filament\Resources\KrsItems\Pages\EditKrsItem;
use App\Filament\Resources\KrsItems\Pages\ListKrsItems;
use App\Filament\Resources\KrsItems\Pages\ViewKrsItem;
use App\Filament\Resources\KrsItems\Schemas\KrsItemForm;
use App\Filament\Resources\KrsItems\Schemas\KrsItemInfolist;
use App\Filament\Resources\KrsItems\Tables\KrsItemsTable;
use App\Models\KrsItem;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KrsItemResource extends Resource
{
    protected static ?string $model = KrsItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $navigationLabel = 'KRS Items';
    protected static UnitEnum|string|null $navigationGroup = 'Akademik';

    protected static ?string $recordTitleAttribute = 'course_id';

    public static function form(Schema $schema): Schema
    {
        return KrsItemForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KrsItemInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KrsItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKrsItems::route('/'),
            'create' => CreateKrsItem::route('/create'),
            'view' => ViewKrsItem::route('/{record}'),
            'edit' => EditKrsItem::route('/{record}/edit'),
        ];
    }
}
