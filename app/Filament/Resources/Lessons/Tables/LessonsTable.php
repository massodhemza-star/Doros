<?php

namespace App\Filament\Prof\Resources\Lessons\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class LessonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('عنوان الدرس')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('module.name_ar')
                    ->label('المادة')
                    ->default(fn ($record) => $record->module?->name_ar ?? $record->module?->name_fr)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('level')
                    ->label('المستوى')
                    ->badge()
                    ->color('info'),

                TextColumn::make('semester')
                    ->label('السداسي')
                    ->formatStateUsing(fn ($state) => 'السداسي ' . $state)
                    ->badge()
                    ->color('gray'),

                TextColumn::make('language')
                    ->label('اللغة')
                    ->formatStateUsing(fn ($state) => match($state) {
                        'ar' => '🇩🇿 عربية',
                        'fr' => '🇫🇷 فرنسية',
                        'en' => '🇬🇧 إنجليزية',
                        default => $state,
                    })
                    ->badge(),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'draft'     => 'gray',
                        'generated' => 'success',
                        'published' => 'warning',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match($state) {
                        'draft'     => 'مسودة',
                        'generated' => 'مولَّد',
                        'published' => 'منشور',
                        default     => $state,
                    }),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y/m/d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'draft'     => 'مسودة',
                        'generated' => 'مولَّد',
                        'published' => 'منشور',
                    ]),

                SelectFilter::make('language')
                    ->label('اللغة')
                    ->options([
                        'ar' => 'العربية',
                        'fr' => 'الفرنسية',
                        'en' => 'الإنجليزية',
                    ]),

                SelectFilter::make('semester')
                    ->label('السداسي')
                    ->options([
                        '1' => 'السداسي 1',
                        '2' => 'السداسي 2',
                        '3' => 'السداسي 3',
                        '4' => 'السداسي 4',
                        '5' => 'السداسي 5',
                        '6' => 'السداسي 6',
                    ]),
            ])

            ->actions([
                ViewAction::make()
                    ->label('عرض الدرس')
                    ->icon('heroicon-o-book-open')
                    ->color('info'),
                    
                EditAction::make()
                    ->label('تعديل'),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('حذف المحدد'),
                ]),
            ])

            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد دروس بعد')
            ->emptyStateDescription('أنشئ درسك الأول بالضغط على زر "درس جديد"')
            ->emptyStateIcon('heroicon-o-document-text');
    }
}