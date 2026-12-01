<?php

namespace App\Filament\Resources\FitToWorkNextActions;

use App\Filament\Resources\FitToWorkNextActions\Pages\CreateFitToWorkNextAction;
use App\Filament\Resources\FitToWorkNextActions\Pages\EditFitToWorkNextAction;
use App\Filament\Resources\FitToWorkNextActions\Pages\ListFitToWorkNextActions;
use App\Filament\Resources\FitToWorkNextActions\Schemas\FitToWorkNextActionForm;
use App\Filament\Resources\FitToWorkNextActions\Tables\FitToWorkNextActionsTable;
use App\Models\FitToWorkNextAction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FitToWorkNextActionResource extends Resource
{
    protected static ?string $model = FitToWorkNextAction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'HSE - Master Fit to Work';

    protected static ?string $navigationLabel = 'Tindak Lanjut (Next Action)';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return FitToWorkNextActionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FitToWorkNextActionsTable::configure($table);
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
            'index' => ListFitToWorkNextActions::route('/'),
            'create' => CreateFitToWorkNextAction::route('/create'),
            'edit' => EditFitToWorkNextAction::route('/{record}/edit'),
        ];
    }
}
