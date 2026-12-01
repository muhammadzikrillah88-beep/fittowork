<?php

namespace App\Filament\Resources\FitToWorkCriterias\Pages;

use App\Filament\Resources\FitToWorkCriterias\FitToWorkCriteriaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFitToWorkCriteria extends EditRecord
{
    protected static string $resource = FitToWorkCriteriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
