<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('gender')
                    ->required()
                    ->default('L'),
                TextInput::make('age')
                    ->required()
                    ->numeric()
                    ->default(30),
                TextInput::make('department')
                    ->required(),
                TextInput::make('position')
                    ->required(),
                TextInput::make('site')
                    ->required()
                    ->default('Satui Mining Project'),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
