<?php

namespace App\Filament\Resources\FitToWorkNextActions\Pages;

use App\Filament\Resources\FitToWorkNextActions\FitToWorkNextActionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFitToWorkNextAction extends EditRecord
{
    protected static string $resource = FitToWorkNextActionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
