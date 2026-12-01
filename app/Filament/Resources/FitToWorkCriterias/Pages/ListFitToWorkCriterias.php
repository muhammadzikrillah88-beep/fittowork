<?php

namespace App\Filament\Resources\FitToWorkCriterias\Pages;

use App\Filament\Resources\FitToWorkCriterias\FitToWorkCriteriaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFitToWorkCriterias extends ListRecords
{
    protected static string $resource = FitToWorkCriteriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
