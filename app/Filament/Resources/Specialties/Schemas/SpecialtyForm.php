<?php

namespace App\Filament\Resources\Specialties\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class SpecialtyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('branch_id')
                    ->label('الشعبة المهنية')
                    ->relationship('branch', 'name') // جلب أسماء الشعب تلقائياً بناءً على العلاقة في الموديل
                    ->required()
                    ->searchable()
                    ->preload(),
                    
                TextInput::make('code')
                    ->label('كود التخصص')
                    ->required()
                    ->unique(ignoreRecord: true),
                    
                TextInput::make('name')
                    ->label('اسم التخصص')
                    ->required(),
            ]);
    }
}