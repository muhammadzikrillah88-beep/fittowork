<?php

namespace App\Filament\Resources\FitToWorkChecks\Pages;

use App\Filament\Resources\FitToWorkChecks\FitToWorkCheckResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFitToWorkCheck extends EditRecord
{
    protected static string $resource = FitToWorkCheckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
