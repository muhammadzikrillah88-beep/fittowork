<?php

namespace App\Filament\Resources\FitToWorkSupervisors\Pages;

use App\Filament\Resources\FitToWorkSupervisors\FitToWorkSupervisorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFitToWorkSupervisor extends EditRecord
{
    protected static string $resource = FitToWorkSupervisorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
