<?php

namespace App\Filament\Resources\FitToWorkChecks\Tables;

use App\Models\FitToWorkCheck;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FitToWorkChecksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('check_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('employee.nik')
                    ->label('NIK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('employee.name')
                    ->label('Nama Pekerja')
                    ->searchable()
                    ->sortable()
                    ->description(fn (FitToWorkCheck $record): string => $record->employee?->position ?? '-'),
                TextColumn::make('employee.department')
                    ->label('Departemen')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('shift')
                    ->label('Shift')
                    ->badge()
                    ->color(fn (string $state): string => str_contains($state, 'Malam') ? 'indigo' : 'info'),
                TextColumn::make('sleep_hours')
                    ->label('Tidur')
                    ->suffix(' jam')
                    ->color(fn (float $state): string => $state < 6.0 ? 'danger' : 'success')
                    ->sortable(),
                TextColumn::make('blood_pressure')
                    ->label('Tensi')
                    ->state(fn (FitToWorkCheck $record): string => "{$record->blood_pressure_systolic}/{$record->blood_pressure_diastolic}")
                    ->color(fn (FitToWorkCheck $record): string => ($record->blood_pressure_systolic >= 140 || $record->blood_pressure_diastolic >= 90) ? 'danger' : 'gray'),
                TextColumn::make('temperature')
                    ->label('Suhu')
                    ->suffix('°C')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'FIT' => 'success',
                        'FIT_WITH_NOTE' => 'warning',
                        'UNFIT' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'FIT' => 'FIT (Layak)',
                        'FIT_WITH_NOTE' => 'FIT W/ NOTE',
                        'UNFIT' => 'UNFIT (Tidak Layak)',
                        default => $state,
                    }),
                TextColumn::make('examiner_name')
                    ->label('Pemeriksa')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('check_date', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Kelayakan')
                    ->options([
                        'FIT' => 'FIT',
                        'FIT_WITH_NOTE' => 'FIT WITH NOTE',
                        'UNFIT' => 'UNFIT',
                    ]),
                SelectFilter::make('shift')
                    ->label('Shift')
                    ->options([
                        'Shift 1 (Siang)' => 'Shift 1 (Siang)',
                        'Shift 2 (Malam)' => 'Shift 2 (Malam)',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
