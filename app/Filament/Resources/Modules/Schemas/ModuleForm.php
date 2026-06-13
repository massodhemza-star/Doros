<?php

namespace App\Filament\Resources\Modules\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section; 
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Builder;

class ModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // القسم الأول: المعلومات (عريض)
                Section::make('معلومات المادة')
                    ->schema([
                        Select::make('branch_id')
                            ->label('الشعبة (لتصفية التخصصات)')
                            ->columnSpanFull() // 🌟 عرض كامل
                            ->options(fn () => \App\Models\Branch::pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->dehydrated(false)
                            ->default(fn () => session('branch_id'))
                            ->afterStateUpdated(function ($state, Set $set) {
                                session(['branch_id' => $state]);
                                $set('specialty_id', null);
                            }),

                        Select::make('specialty_id')
                            ->label('التخصص المعني')
                            ->columnSpanFull() // 🌟 عرض كامل
                            ->relationship(
                                name: 'specialty', 
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query->when(
                                    $get('branch_id') ?? session('branch_id'),
                                    fn ($query, $branchId) => $query->where('branch_id', $branchId)
                                )
                            )
                            ->searchable(['name', 'code'])
                            ->default(fn () => session('specialty_id'))
                            ->afterStateUpdated(fn ($state) => session(['specialty_id' => $state]))
                            ->live()
                            ->getOptionLabelFromRecordUsing(function ($record) {
                                $modeName = $record->trainingMode ? $record->trainingMode->name : 'غير محدد';
                                return "<div style='font-size: 1.1rem; padding: 5px; display: flex; justify-content: space-between;'>
                                            <span>{$record->name}</span>
                                            <span style='background:#ef4444; color:white; padding: 2px 8px; border-radius:4px;'>{$modeName}</span>
                                        </div>";
                            })
                            ->allowHtml()
                            ->preload()
                            ->required(),

                        TextInput::make('name_ar')->columnSpanFull()->label('الاسم بالعربية')->extraAttributes(['style' => 'font-size: 1.2rem; height: 3.5rem;']),
                        TextInput::make('name_fr')->columnSpanFull()->label('الاسم بالفرنسية')->extraAttributes(['style' => 'font-size: 1.2rem; height: 3.5rem;']),
                        TextInput::make('program_year')
                            ->numeric()
                            ->columnSpanFull()
                            ->label('سنة البرنامج')
                            ->extraAttributes(['style' => 'font-size: 1.2rem; height: 3.5rem;'])
                            ->default(fn () => session('program_year'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state) => session(['program_year' => $state])),
                            
                        TextInput::make('code')->columnSpan(1)->label('كود المادة')->extraAttributes(['style' => 'font-size: 1.2rem; height: 3.5rem;']),
                        TextInput::make('coefficient')->columnSpan(1)->numeric()->label('المعامل')->extraAttributes(['style' => 'font-size: 1.2rem; height: 3.5rem;']),
                        TextInput::make('hourly_volume')->columnSpan(1)->numeric()->label('الحجم الساعي')->extraAttributes(['style' => 'font-size: 1.2rem; height: 3.5rem;']),
                    ])->columns(3), // تقسيم الحقول الأخيرة لثلاثة أعمدة

                // القسم الثاني: الإدارة (تحت الأول مباشرة)
                Section::make('الإدارة والرقابة')
                    ->schema([
                        Toggle::make('is_approved')
                            ->label('مادة معتمدة (مرئية للأساتذة)')
                            ->default(true)
                            ->extraAttributes(['style' => 'transform: scale(1.5); margin-right: 20px;']),
                    ]),
            ]);
    }
}