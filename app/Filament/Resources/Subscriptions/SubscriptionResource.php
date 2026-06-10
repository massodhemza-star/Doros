<?php

namespace App\Filament\Resources\Subscriptions;

// ... اترك سطر namespace وسطر استدعاء Pages كما هما في ملفك ...

use App\Models\Subscription;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;

    public static function getNavigationIcon(): string|null
    {
        return 'heroicon-o-clipboard-document-check'; // أيقونة مناسبة للاشتراكات
    }

    public static function getPluralModelLabel(): string
    {
        return __('Subscriptions');
    }

    public static function getModelLabel(): string
    {
        return __('Subscription');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Select::make('user_id')
                    ->label(__('Teacher'))
                    ->relationship('user', 'name') // جلب أسماء الأساتذة من قاعدة البيانات
                    ->searchable()
                    ->required(),

                Components\Select::make('package_id')
                    ->label(__('Package'))
                    ->relationship('package', 'name') // جلب أسماء الباقات من قاعدة البيانات
                    ->searchable()
                    ->required(),

                Components\DateTimePicker::make('starts_at')
                    ->label(__('Starts At'))
                    ->default(now())
                    ->required(),

                Components\DateTimePicker::make('ends_at')
                    ->label(__('Ends At'))
                    ->default(now()->addDays(30))
                    ->required(),

                Components\TextInput::make('lessons_used_this_month')
                    ->label(__('Lessons Used This Month'))
                    ->numeric()
                    ->default(0)
                    ->required(),

                Components\TextInput::make('lessons_used_today')
                    ->label(__('Lessons Used Today'))
                    ->numeric()
                    ->default(0)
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
                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('Teacher'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('package.name')
                    ->label(__('Package'))
                    ->searchable()
                    ->sortable()
                    ->badge(),

                Tables\Columns\TextColumn::make('starts_at')
                    ->label(__('Starts At'))
                    ->dateTime('Y-m-d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('ends_at')
                    ->label(__('Ends At'))
                    ->dateTime('Y-m-d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('lessons_used_this_month')
                    ->label(__('Lessons Used This Month'))
                    ->sortable(),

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

    // ... اترك دالة getPages كما هي في ملفك ...
}