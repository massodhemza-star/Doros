<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('package_id')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('starts_at')
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->required(),
                TextInput::make('lessons_used_this_month')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('lessons_used_today')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('last_lesson_date'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
