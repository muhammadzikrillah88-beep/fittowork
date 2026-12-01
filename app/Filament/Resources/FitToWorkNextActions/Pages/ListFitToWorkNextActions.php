<?php

namespace App\Filament\Resources\FitToWorkNextActions\Pages;

use App\Filament\Resources\FitToWorkNextActions\FitToWorkNextActionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFitToWorkNextActions extends ListRecords
{
    protected static string $resource = FitToWorkNextActionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
