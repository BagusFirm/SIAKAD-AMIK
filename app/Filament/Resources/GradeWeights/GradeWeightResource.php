<?php

namespace App\Filament\Resources\GradeWeights;

use App\Filament\Resources\GradeWeights\Pages\CreateGradeWeight;
use App\Filament\Resources\GradeWeights\Pages\EditGradeWeight;
use App\Filament\Resources\GradeWeights\Pages\ListGradeWeights;
use App\Filament\Resources\GradeWeights\Pages\ViewGradeWeight;
use App\Filament\Resources\GradeWeights\Schemas\GradeWeightForm;
use App\Filament\Resources\GradeWeights\Schemas\GradeWeightInfolist;
use App\Filament\Resources\GradeWeights\Tables\GradeWeightsTable;
use App\Models\GradeWeight;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GradeWeightResource extends Resource
{
    protected static ?string $model = GradeWeight::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static ?string $navigationLabel = 'Bobot Nilai';
    protected static UnitEnum|string|null $navigationGroup = 'Akademik';

    protected static ?string $recordTitleAttribute = 'grade';

    public static function form(Schema $schema): Schema
    {
        return GradeWeightForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GradeWeightInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GradeWeightsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGradeWeights::route('/'),
            'create' => CreateGradeWeight::route('/create'),
            'view' => ViewGradeWeight::route('/{record}'),
            'edit' => EditGradeWeight::route('/{record}/edit'),
        ];
    }
}
