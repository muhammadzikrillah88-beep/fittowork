<?php

namespace App\Filament\Resources\FitToWorkCriterias\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FitToWorkCriteriaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('criteria_code')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('category')
                    ->required(),
                TextInput::make('normal_min')
                    ->numeric()
                    ->default(null),
                TextInput::make('normal_max')
                    ->numeric()
                    ->default(null),
                TextInput::make('warning_min')
                    ->numeric()
                    ->default(null),
                TextInput::make('warning_max')
                    ->numeric()
                    ->default(null),
                TextInput::make('unfit_threshold')
                    ->default(null),
                TextInput::make('unit')
                    ->default(null),
                Textarea::make('action_guideline')
                    ->default(null)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
