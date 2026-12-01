<?php

namespace App\Filament\Resources\FitToWorkQuestions;

use App\Filament\Resources\FitToWorkQuestions\Pages\CreateFitToWorkQuestion;
use App\Filament\Resources\FitToWorkQuestions\Pages\EditFitToWorkQuestion;
use App\Filament\Resources\FitToWorkQuestions\Pages\ListFitToWorkQuestions;
use App\Filament\Resources\FitToWorkQuestions\Schemas\FitToWorkQuestionForm;
use App\Filament\Resources\FitToWorkQuestions\Tables\FitToWorkQuestionsTable;
use App\Models\FitToWorkQuestion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FitToWorkQuestionResource extends Resource
{
    protected static ?string $model = FitToWorkQuestion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static string|UnitEnum|null $navigationGroup = 'HSE - Master Fit to Work';

    protected static ?string $navigationLabel = 'Pertanyaan Assessment';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return FitToWorkQuestionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FitToWorkQuestionsTable::configure($table);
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
            'index' => ListFitToWorkQuestions::route('/'),
            'create' => CreateFitToWorkQuestion::route('/create'),
            'edit' => EditFitToWorkQuestion::route('/{record}/edit'),
        ];
    }
}
