<?php

namespace App\Filament\Resources\TrainingModes\Pages;

use App\Filament\Resources\TrainingModes\TrainingModeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTrainingMode extends EditRecord
{
    protected static string $resource = TrainingModeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
