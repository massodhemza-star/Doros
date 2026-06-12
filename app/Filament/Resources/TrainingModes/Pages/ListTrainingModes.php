<?php

namespace App\Filament\Resources\TrainingModes\Pages;

use App\Filament\Resources\TrainingModes\TrainingModeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrainingModes extends ListRecords
{
    protected static string $resource = TrainingModeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
