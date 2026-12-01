<?php

namespace App\Filament\Resources\FitToWorkNextActions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FitToWorkNextActionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('action_code')
                    ->required(),
                TextInput::make('action_name')
                    ->required(),
                TextInput::make('action_type')
                    ->required()
                    ->default('REST'),
                TextInput::make('severity_trigger')
                    ->required()
                    ->default('ALL'),
                TextInput::make('target_role')
                    ->required()
                    ->default('Paramedic Site'),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('duration_minutes')
                    ->numeric()
                    ->default(null),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(1),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
