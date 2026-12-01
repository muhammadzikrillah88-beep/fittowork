<?php

namespace App\Filament\Resources\FitToWorkChecks\Pages;

use App\Filament\Resources\FitToWorkChecks\FitToWorkCheckResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFitToWorkChecks extends ListRecords
{
    protected static string $resource = FitToWorkCheckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
