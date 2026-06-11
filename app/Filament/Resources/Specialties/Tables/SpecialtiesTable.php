<?php

namespace App\Filament\Resources\Specialties\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

// 🌟 استدعاء الأزرار من المسار الصحيح المتوافق مع إصدارك
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class SpecialtiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('الرقم')
                    ->sortable(),
                TextColumn::make('branch.name') 
                    ->label('الشعبة')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('code')
                    ->label('كود التخصص')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('اسم التخصص')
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