<?php

namespace App\Filament\Resources\Krs;

use App\Filament\Resources\Krs\Pages\CreateKrs;
use App\Filament\Resources\Krs\Pages\EditKrs;
use App\Filament\Resources\Krs\Pages\ListKrs;
use App\Filament\Resources\Krs\Pages\ViewKrs;
use App\Filament\Resources\Krs\Schemas\KrsForm;
use App\Filament\Resources\Krs\Schemas\KrsInfolist;
use App\Filament\Resources\Krs\Tables\KrsTable;
use App\Models\Krs;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KrsResource extends Resource
{
    protected static ?string $model = Krs::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'KRS';
    protected static UnitEnum|string|null $navigationGroup = 'Akademik';

    protected static ?string $recordTitleAttribute = 'student_id';

    public static function form(Schema $schema): Schema
    {
        return KrsForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KrsInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KrsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKrs::route('/'),
            'create' => CreateKrs::route('/create'),
            'view' => ViewKrs::route('/{record}'),
            'edit' => EditKrs::route('/{record}/edit'),
        ];
    }
}
