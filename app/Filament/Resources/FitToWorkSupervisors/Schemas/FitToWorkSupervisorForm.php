<?php

namespace App\Filament\Resources\FitToWorkSupervisors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FitToWorkSupervisorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                    ->default(null),
                TextInput::make('name')
                    ->required(),
                TextInput::make('position')
                    ->required(),
                TextInput::make('department')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->default(null),
                TextInput::make('site_code')
                    ->required()
                    ->default('STC'),
                TextInput::make('company_code')
                    ->required()
                    ->default('TIM'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
