<?php

namespace App\Filament\Resources\FitToWorkSupervisors\Pages;

use App\Filament\Resources\FitToWorkSupervisors\FitToWorkSupervisorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFitToWorkSupervisors extends ListRecords
{
    protected static string $resource = FitToWorkSupervisorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
