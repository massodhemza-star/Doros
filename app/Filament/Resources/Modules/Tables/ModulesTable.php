<?php

namespace App\Filament\Resources\Modules\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction; // 🌟 التعديل الصحيح لـ Filament v5 هنا
use Filament\Actions\BulkActionGroup; // 🌟 التعديل هنا أيضاً
use Filament\Actions\DeleteBulkAction; // 🌟 والتعديل هنا أيضاً

class ModulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_ar')
                    ->label('المادة (عربي)')
                    ->searchable(),

                TextColumn::make('specialty.name') // تأكد من اسم حقل التخصص كما في الاستمارة
                    ->label('التخصص')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('program_year')
                    ->label('سنة البرنامج')
                    ->sortable()
                    ->badge(),

                ToggleColumn::make('is_approved')
                    ->label('معتمدة؟')
                    ->sortable(),

                TextColumn::make('creator.name')
                    ->label('أضيفت بواسطة')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_approved')
                    ->label('حالة الاعتماد')
                    ->trueLabel('المواد المعتمدة فقط')
                    ->falseLabel('مواد بانتظار المراجعة')
                    ->native(false),

                SelectFilter::make('program_year')
                    ->options([
                        2011 => 'برنامج 2011',
                        2023 => 'برنامج 2023 (محيّن)',
                    ])
                    ->label('تصفية حسب البرنامج'),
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