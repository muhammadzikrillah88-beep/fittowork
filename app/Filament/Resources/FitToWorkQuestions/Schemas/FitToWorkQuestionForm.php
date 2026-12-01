<?php

namespace App\Filament\Resources\FitToWorkQuestions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FitToWorkQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('question_code')
                    ->required(),
                Textarea::make('question_indonesian')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('question_english')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('question_type')
                    ->required()
                    ->default('text'),
                Textarea::make('options')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('placeholder')
                    ->default(null),
                TextInput::make('category')
                    ->required()
                    ->default('GENERAL'),
                Toggle::make('is_mandatory_when_yes')
                    ->required(),
                TextInput::make('risk_level')
                    ->required()
                    ->default('FIT_WITH_NOTE'),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(1),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
