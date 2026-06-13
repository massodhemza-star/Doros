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
        // ستايل الخط العربي الموحد
        $style = "font-family: 'Cairo', sans-serif !important; font-size: 1.4rem !important; height: 3.8rem !important; padding: 10px !important;";

        return $schema
            ->components([
                Section::make('معلومات المادة')
                    ->schema([
                        
                        // 1. حقل الشعبة (مطلوب إجباري للتحقق)
                        Select::make('branch_id')
                            ->label('الشعبة (لتصفية التخصصات)')
                            ->columnSpanFull()
                            ->options(function () use ($style) {
                                return \App\Models\Branch::all()->mapWithKeys(function ($branch) use ($style) {
                                    return [
                                        $branch->id => "<div style='$style display: flex; align-items: center; gap: 25px;'>
                                                            <span style='background-color: #2563eb; color: white; padding: 4px 0; border-radius: 6px; font-weight: bold; font-size: 0.9em; width: 90px; display: inline-block; flex-shrink: 0; text-align: center; margin-right: 5px;'>
                                                                {$branch->code}
                                                            </span>
                                                            <span style='white-space: nowrap; padding-right : 20px;'>{$branch->name}</span>
                                                        </div>"
                                    ];
                                });
                            })
                            ->allowHtml()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required() // 🌟 إجبارية الاختيار قبل الحفظ
                            ->dehydrated(false)
                            ->default(fn () => session('branch_id'))
                            ->afterStateUpdated(function ($state, Set $set) {
                                session(['branch_id' => $state]);
                                $set('training_mode_id', null);
                                $set('specialty_id', null);
                            })
                            ->extraAttributes(['style' => $style]),

                        // 2. حقل نمط التكوين (مطلوب إجباري للتحقق)
                        Select::make('training_mode_id')
                            ->label('نمط التكوين')
                            ->columnSpanFull()
                            ->options(fn () => \App\Models\TrainingMode::pluck('name', 'id'))
                            ->live()
                            ->required() // 🌟 إجبارية الاختيار قبل الحفظ
                            ->dehydrated(false)
                            ->default(fn () => session('training_mode_id'))
                            ->afterStateUpdated(function ($state, Set $set) {
                                session(['training_mode_id' => $state]);
                                $set('specialty_id', null);
                            })
                            ->extraAttributes(['style' => $style]),

                        // 3. حقل التخصص (مطلوب إجباري للتحقق)
                        Select::make('specialty_id')
                            ->label('التخصص المعني')
                            ->columnSpanFull()
                            ->relationship(
                                name: 'specialty', 
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query->when(
                                    $get('branch_id') ?? session('branch_id'),
                                    fn ($query, $branchId) => $query->where('branch_id', $branchId)
                                )->when(
                                    $get('training_mode_id') ?? session('training_mode_id'),
                                    fn ($query, $modeId) => $query->where('training_mode_id', $modeId)
                                )
                            )
                            ->searchable(['name', 'code'])
                            ->default(fn () => session('specialty_id'))
                            ->afterStateUpdated(fn ($state) => session(['specialty_id' => $state]))
                            ->live()
                            ->allowHtml()
                            ->preload()
                            ->required() // 🌟 إجبارية الاختيار قبل الحفظ
                            ->extraAttributes(['style' => $style])
                            ->getOptionLabelFromRecordUsing(function ($record) use ($style) {
                                $cleanCode = str_replace('A', '', $record->code);
                                return "<div style='$style display: flex; align-items: center; gap: 25px;'>
                                            <span style='background-color: #2563eb; color: white; padding: 4px 0; border-radius: 6px; font-weight: bold; font-size: 0.9em; width: 90px; display: inline-block; flex-shrink: 0; text-align: center; margin-right: 5px;'>
                                                {$cleanCode}
                                            </span>
                                            <span style='white-space: nowrap; padding-right : 20px;'>{$record->name}</span>
                                        </div>";
                            }),

                        // 4. حقل الاسم بالعربية (مطلوب إذا كان الفرنسي فارغاً)
                        TextInput::make('name_ar')
                            ->columnSpanFull()
                            ->label('الاسم بالعربية')
                            ->requiredWithout('name_fr') // 🌟 مطلوب في حال غياب الاسم الفرنسي
                            ->validationMessages([
                                'required_without' => 'يجب ملء الاسم بالعربية أو بالفرنسية على الأقل.',
                            ])
                            ->extraAttributes(['style' => $style]),

                        // 5. حقل الاسم بالفرنسية (مطلوب إذا كان العربي فارغاً)
                        TextInput::make('name_fr')
                            ->columnSpanFull()
                            ->label('الاسم بالفرنسية')
                            ->requiredWithout('name_ar') // 🌟 مطلوب في حال غياب الاسم العربي
                            ->validationMessages([
                                'required_without' => 'يجب ملء الاسم بالفرنسية أو بالعربية على الأقل.',
                            ])
                            ->extraAttributes(['style' => $style]),

                        TextInput::make('program_year')
                            ->numeric()
                            ->columnSpanFull()
                            ->label('سنة البرنامج')
                            ->default(fn () => session('program_year'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state) => session(['program_year' => $state]))
                            ->extraAttributes(['style' => $style]),
                            
                        TextInput::make('code')->columnSpan(1)->label('كود المادة')->extraAttributes(['style' => $style]),
                        TextInput::make('coefficient')->columnSpan(1)->numeric()->label('المعامل')->extraAttributes(['style' => $style]),
                        TextInput::make('hourly_volume')->columnSpan(1)->numeric()->label('الحجم الساعي')->extraAttributes(['style' => $style]),
                    ])->columns(3),

                Section::make('الإدارة والرقابة')
                    ->schema([
                        Toggle::make('is_approved')
                            ->label('مادة معتمدة (مرئية للأساتذة)')
                            ->default(true)
                            ->extraAttributes(['style' => 'transform: scale(1.5); margin: 20px;']),
                    ]),
            ]);
    }
}