<?php

namespace App\Filament\Resources\Modules\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class ModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('specialty_id')
                    ->label('التخصص')
                    ->relationship('specialty', 'name') // سحب التخصصات المتاحة من قاعدة البيانات
                    ->required()
                    ->searchable()
                    ->preload(),
                    
                TextInput::make('name')
                    ->label('اسم المادة (المقياس)')
                    ->required(),
                    
                TextInput::make('program_version')
                    ->label('طبعة البرنامج (مثال: 2023)')
                    ->required(),
            ]);
    }
}