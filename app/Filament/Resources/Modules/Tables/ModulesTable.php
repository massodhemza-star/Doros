<?php

namespace App\Filament\Resources\Modules\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

// 🌟 استدعاء الأزرار من المسار الصحيح المتوافق مع إصدارك
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class ModulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('الرقم')
                    ->sortable(),
                TextColumn::make('specialty.name')
                    ->label('التخصص')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->label('اسم المادة')
                    ->searchable(),
                TextColumn::make('program_version')
                    ->label('طبعة البرنامج')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}