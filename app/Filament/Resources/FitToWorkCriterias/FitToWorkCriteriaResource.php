<?php

namespace App\Filament\Resources\FitToWorkCriterias;

use App\Filament\Resources\FitToWorkCriterias\Pages\CreateFitToWorkCriteria;
use App\Filament\Resources\FitToWorkCriterias\Pages\EditFitToWorkCriteria;
use App\Filament\Resources\FitToWorkCriterias\Pages\ListFitToWorkCriterias;
use App\Filament\Resources\FitToWorkCriterias\Schemas\FitToWorkCriteriaForm;
use App\Filament\Resources\FitToWorkCriterias\Tables\FitToWorkCriteriasTable;
use App\Models\FitToWorkCriteria;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FitToWorkCriteriaResource extends Resource
{
    protected static ?string $model = FitToWorkCriteria::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'HSE - Master Fit to Work';

    protected static ?string $navigationLabel = 'Parameter & Kriteria Kebugaran';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return FitToWorkCriteriaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FitToWorkCriteriasTable::configure($table);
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
            'index' => ListFitToWorkCriterias::route('/'),
            'create' => CreateFitToWorkCriteria::route('/create'),
            'edit' => EditFitToWorkCriteria::route('/{record}/edit'),
        ];
    }
}
