<?php

namespace App\Filament\Resources\FitToWorkQuestions\Pages;

use App\Filament\Resources\FitToWorkQuestions\FitToWorkQuestionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFitToWorkQuestion extends EditRecord
{
    protected static string $resource = FitToWorkQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
