<?php

namespace App\Filament\Resources\FitToWorkSupervisors;

use App\Filament\Resources\FitToWorkSupervisors\Pages\CreateFitToWorkSupervisor;
use App\Filament\Resources\FitToWorkSupervisors\Pages\EditFitToWorkSupervisor;
use App\Filament\Resources\FitToWorkSupervisors\Pages\ListFitToWorkSupervisors;
use App\Filament\Resources\FitToWorkSupervisors\Schemas\FitToWorkSupervisorForm;
use App\Filament\Resources\FitToWorkSupervisors\Tables\FitToWorkSupervisorsTable;
use App\Models\FitToWorkSupervisor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FitToWorkSupervisorResource extends Resource
{
    protected static ?string $model = FitToWorkSupervisor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'HSE - Master Fit to Work';

    protected static ?string $navigationLabel = 'Pengawas & Paramedis';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return FitToWorkSupervisorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FitToWorkSupervisorsTable::configure($table);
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
            'index' => ListFitToWorkSupervisors::route('/'),
            'create' => CreateFitToWorkSupervisor::route('/create'),
            'edit' => EditFitToWorkSupervisor::route('/{record}/edit'),
        ];
    }
}
