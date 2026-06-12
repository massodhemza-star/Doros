<?php

namespace App\Filament\Resources\TrainingModes\Schemas;

use Filament\Forms\Components\TextInput;

class TrainingModeForm
{
    public static function schema(): array
    {
        return [
            TextInput::make('name')
                ->label('اسم نمط التكوين')
                ->placeholder('مثال: حضوري، تمهين، معابر...')
                ->required()
                ->maxLength(255),

        ];
    }
}