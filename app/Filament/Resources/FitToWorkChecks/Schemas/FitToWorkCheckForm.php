<?php

namespace App\Filament\Resources\FitToWorkChecks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FitToWorkCheckForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->required(),
                DatePicker::make('check_date')
                    ->required(),
                TextInput::make('shift')
                    ->required(),
                TextInput::make('sleep_hours')
                    ->required()
                    ->numeric()
                    ->default(7.0),
                TimePicker::make('wake_up_time')
                    ->required(),
                Toggle::make('is_feeling_sick')
                    ->required(),
                Textarea::make('sick_symptoms')
                    ->default(null)
                    ->columnSpanFull(),
                Toggle::make('is_taking_medication')
                    ->required(),
                TextInput::make('medication_name')
                    ->default(null),
                Toggle::make('alcohol_consumed')
                    ->required(),
                Toggle::make('has_family_problem')
                    ->required(),
                TextInput::make('blood_pressure_systolic')
                    ->required()
                    ->numeric()
                    ->default(120),
                TextInput::make('blood_pressure_diastolic')
                    ->required()
                    ->numeric()
                    ->default(80),
                TextInput::make('pulse_rate')
                    ->required()
                    ->numeric()
                    ->default(75),
                TextInput::make('temperature')
                    ->required()
                    ->numeric()
                    ->default(36.5),
                Toggle::make('fatigue_test_passed')
                    ->required(),
                Select::make('status')
                    ->options(['FIT' => 'F i t', 'FIT_WITH_NOTE' => 'F i t  w i t h  n o t e', 'UNFIT' => 'U n f i t'])
                    ->default('FIT')
                    ->required(),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('action_taken')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('examiner_name')
                    ->required()
                    ->default('Paramedic Site HSE'),
            ]);
    }
}
