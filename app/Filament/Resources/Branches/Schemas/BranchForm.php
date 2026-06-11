<?php

namespace App\Filament\Resources\Branches\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('كود الشعبة')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('name')
                    ->label('اسم الشعبة')
                    ->required(),
            ]);
    }
}