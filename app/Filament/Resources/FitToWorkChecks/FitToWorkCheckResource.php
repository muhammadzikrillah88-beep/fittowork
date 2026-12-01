<?php

namespace App\Filament\Resources\FitToWorkChecks;

use App\Filament\Resources\FitToWorkChecks\Pages\CreateFitToWorkCheck;
use App\Filament\Resources\FitToWorkChecks\Pages\EditFitToWorkCheck;
use App\Filament\Resources\FitToWorkChecks\Pages\ListFitToWorkChecks;
use App\Filament\Resources\FitToWorkChecks\Schemas\FitToWorkCheckForm;
use App\Filament\Resources\FitToWorkChecks\Tables\FitToWorkChecksTable;
use App\Models\FitToWorkCheck;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FitToWorkCheckResource extends Resource
{
    protected static ?string $model = FitToWorkCheck::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'HSE - Operation';

    protected static ?string $navigationLabel = 'Fit to Work (Daily)';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return FitToWorkCheckForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FitToWorkChecksTable::configure($table);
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
            'index' => ListFitToWorkChecks::route('/'),
            'create' => CreateFitToWorkCheck::route('/create'),
            'edit' => EditFitToWorkCheck::route('/{record}/edit'),
        ];
    }
}
