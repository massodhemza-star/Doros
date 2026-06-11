<?php

namespace App\Filament\Resources\Branches\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

// 🌟 المسارات الصحيحة للأزرار في الهيكلية الجديدة لـ Filament v5
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('الرقم')
                    ->sortable(),
                TextColumn::make('code')
                    ->label('كود الشعبة')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('اسم الشعبة')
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