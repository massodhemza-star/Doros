<?php

namespace App\Filament\Resources\TrainingModes;

use App\Models\TrainingMode;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Filament\Resources\TrainingModes\Pages;
use App\Filament\Resources\TrainingModes\Schemas\TrainingModeForm;
use App\Filament\Resources\TrainingModes\Tables\TrainingModesTable;

class TrainingModeResource extends Resource
{
    protected static ?string $model = TrainingMode::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-academic-cap'; 
    
    protected static ?string $navigationLabel = 'أنماط التكوين';
    protected static ?string $modelLabel = 'نمط تكوين';
    protected static ?string $pluralModelLabel = 'أنماط التكوين';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema(TrainingModeForm::schema());
    }

    public static function table(Table $table): Table
    {
        return TrainingModesTable::configure($table);    }

    // التعديل تم هنا: تم ربط المسارات بالملفات الثلاثة الموجودة لديك بنجاح
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTrainingModes::route('/'),
            'create' => Pages\CreateTrainingMode::route('/create'),
            'edit' => Pages\EditTrainingMode::route('/{record}/edit'),
        ];
    }
}