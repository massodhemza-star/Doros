<?php

namespace App\Filament\Resources\Packages;

use App\Filament\Resources\Packages\Pages;
use App\Models\Package;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components;
use Filament\Tables;
use Filament\Tables\Table;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    public static function getNavigationIcon(): string|null
    {
        return 'heroicon-o-credit-card';
    }

    public static function getPluralModelLabel(): string
    {
        return __('Packages');
    }

    public static function getModelLabel(): string
    {
        return __('Package');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\TextInput::make('name')
                    ->label(__('Name'))
                    ->required()
                    ->maxLength(255),

                Components\TextInput::make('price')
                    ->label(__('Price'))
                    ->numeric()
                    ->prefix('DA')
                    ->required(),

                Components\TextInput::make('monthly_lesson_limit')
                    ->label(__('Monthly Lesson Limit'))
                    ->numeric()
                    ->required(),

                Components\TextInput::make('daily_lesson_limit')
                    ->label(__('Daily Lesson Limit'))
                    ->numeric()
                    ->placeholder('اختياري'),

                Components\TextInput::make('duration_in_days')
                    ->label(__('Duration (Days)'))
                    ->numeric()
                    ->default(30)
                    ->required(),

                Components\Toggle::make('is_active')
                    ->label(__('Status'))
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->label(__('Price'))
                    ->money('DZD')
                    ->sortable(),

                Tables\Columns\TextColumn::make('monthly_lesson_limit')
                    ->label(__('Monthly Lesson Limit')),

                Tables\Columns\TextColumn::make('duration_in_days')
                    ->label(__('Duration (Days)')),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('Status')),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPackages::route('/'),
            'create' => Pages\CreatePackage::route('/create'),
            'edit' => Pages\EditPackage::route('/{record}/edit'),
        ];
    }
}