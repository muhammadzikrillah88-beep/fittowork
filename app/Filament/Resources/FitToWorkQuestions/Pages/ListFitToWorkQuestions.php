<?php

namespace App\Filament\Resources\FitToWorkQuestions\Pages;

use App\Filament\Resources\FitToWorkQuestions\FitToWorkQuestionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFitToWorkQuestions extends ListRecords
{
    protected static string $resource = FitToWorkQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
