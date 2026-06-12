<?php

namespace App\Filament\Resources\TrainingModes\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

// 🌟 استخدم نفس مسارات الاستدعاء الموجودة في SpecialtiesTable.php بالضبط
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class TrainingModesTable
{
    // 🌟 غيّر اسم الدالة من table إلى configure لتطابق SpecialtiesTable.php
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('الرقم')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('اسم النمط')
                    ->searchable()
                    ->sortable(),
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