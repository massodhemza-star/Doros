<?php

namespace App\Filament\Prof\Resources\Lessons\Schemas;

use App\Models\Branch;
use App\Models\Module;
use App\Models\Specialty;
use Filament\Forms\Components\Actions\Action;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class LessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // ══════════════════════════════════════════
            // القسم 1: التصنيف (شعبة → تخصص → مادة)
            // ══════════════════════════════════════════
            Section::make('التصنيف الدراسي')
                ->description('اختر الشعبة ثم التخصص ثم المادة')
                ->icon('heroicon-o-academic-cap')
                ->schema([
                    Grid::make(3)->schema([

                        // 1. الشعبة
                        Select::make('branch_id')
                            ->label('الشعبة')
                            ->options(Branch::pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required()
                            ->dehydrated(false)
                            ->afterStateUpdated(function (Set $set) {
                                $set('specialty_id', null);
                                $set('module_id', null);
                            }),

                        // 2. التخصص (يعتمد على الشعبة)
                        Select::make('specialty_id')
                            ->label('التخصص')
                            ->options(function (Get $get) {
                                $branchId = $get('branch_id');
                                if (! $branchId) return [];
                                return Specialty::where('branch_id', $branchId)
                                    ->get()
                                    ->mapWithKeys(fn ($s) => [$s->id => $s->code . ' — ' . $s->name]);
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required()
                            ->dehydrated(false)
                            ->disabled(fn (Get $get) => ! $get('branch_id'))
                            ->afterStateUpdated(fn (Set $set) => $set('module_id', null)),

                        // 3. المادة (يعتمد على التخصص)
                        Select::make('module_id')
                            ->label('المادة (المقياس)')
                            ->options(function (Get $get) {
                                $specialtyId = $get('specialty_id');
                                if (! $specialtyId) return [];
                                return Module::where('specialty_id', $specialtyId)
                                    ->where('is_approved', true)
                                    ->get()
                                    ->mapWithKeys(function ($m) {
                                        // عرض الاسم العربي إن وجد وإلا الفرنسي
                                        $name = $m->name_ar ?? $m->name_fr ?? 'بدون اسم';
                                        return [$m->id => $name];
                                    });
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required()
                            ->disabled(fn (Get $get) => ! $get('specialty_id')),
                    ]),
                ]),

            // ══════════════════════════════════════════
            // القسم 2: المقاربة البيداغوجية
            // ══════════════════════════════════════════
            Section::make('المقاربة البيداغوجية')
                ->icon('heroicon-o-light-bulb')
                ->schema([
                    ToggleButtons::make('pedagogical_approach')
                        ->label('اختر المقاربة البيداغوجية')
                        ->options([
                            'objectives'    => 'بالأهداف',
                            'lesson_flow'   => 'بالأغراض / سير الدرس',
                            'competencies'  => 'بالكفاءات (APC)',
                        ])
                        ->icons([
                            'objectives'   => 'heroicon-o-viewfinder-circle',
                            'lesson_flow'  => 'heroicon-o-presentation-chart-line',
                            'competencies' => 'heroicon-o-square-3-stack-3d',
                        ])
                        ->colors([
                            'objectives'   => 'info',
                            'lesson_flow'  => 'danger',
                            'competencies' => 'warning',
                        ])
                        ->inline()
                        ->grouped()
                        ->required()
                        ->default('lesson_flow'),
                ]),

            // ══════════════════════════════════════════
            // القسم 3: نمط التكوين
            // ══════════════════════════════════════════
            Section::make('نمط التكوين')
                ->icon('heroicon-o-building-office-2')
                ->schema([
                    ToggleButtons::make('training_type')
                        ->label('نمط التكوين')
                        ->options([
                            'presential'  => 'حضوري',
                            'apprenticeship' => 'تمهين',
                        ])
                        ->icons([
                            'presential'     => 'heroicon-o-users',
                            'apprenticeship' => 'heroicon-o-building-office',
                        ])
                        ->colors([
                            'presential'     => 'gray',
                            'apprenticeship' => 'success',
                        ])
                        ->inline()
                        ->required()
                        ->default('presential'),
                ]),

            // ══════════════════════════════════════════
            // القسم 4: معلومات الدرس
            // ══════════════════════════════════════════
            Section::make('معلومات الدرس')
                ->icon('heroicon-o-document-text')
                ->schema([
                    Grid::make(2)->schema([

                        // اسم الأستاذ (تلقائي من auth)
                        TextInput::make('teacher_name')
                            ->label('اسم الأستاذ')
                            ->default(fn () => auth()->user()?->name)
                            ->required()
                            ->dehydrated(false),

                        // اسم المركز
                        TextInput::make('center_name')
                            ->label('اسم المركز')
                            ->placeholder('مثال: القليعة')
                            ->required()
                            ->dehydrated(false),

                        // المستوى
                        Select::make('level')
                            ->label('المستوى')
                            ->options([
                                'تأهيلي' => 'تأهيلي',
                                'CAP'    => 'شهادة الكفاءة المهنية (CAP)',
                                'CMP'    => 'شهادة التحكم المهني (CMP)',
                                'BT'     => 'تقني (BT)',
                                'BTS'    => 'تقني سامي (BTS)',
                                'TS'     => 'تقني سامي (TS)',
                            ])
                            ->required(),

                        // السداسي
                        Select::make('semester')
                            ->label('السداسي')
                            ->options([
                                '1' => 'السداسي 1',
                                '2' => 'السداسي 2',
                                '3' => 'السداسي 3',
                                '4' => 'السداسي 4',
                                '5' => 'السداسي 5',
                                '6' => 'السداسي 6',
                            ])
                            ->required(),

                        // السنة الدراسية
                        TextInput::make('academic_year')
                            ->label('السنة الدراسية')
                            ->default(fn () => now()->year)
                            ->required(),

                        // مدة الدرس
                        TextInput::make('duration')
                            ->label('مدة الدرس')
                            ->placeholder('مثال: 2سا، 1سا30د')
                            ->required(),

                        // عنوان الدرس (كامل العرض)
                        TextInput::make('title')
                            ->label('عنوان الدرس')
                            ->placeholder('أدخل عنوان الدرس هنا...')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
                ]),

            // ══════════════════════════════════════════
            // القسم 5: خيارات إضافية
            // ══════════════════════════════════════════
            Section::make('خيارات إضافية')
                ->icon('heroicon-o-adjustments-horizontal')
                ->schema([
                    Grid::make(3)->schema([

                        // حجم الدرس
                        Select::make('lesson_size')
                            ->label('حجم الدرس')
                            ->options([
                                'brief'    => 'حجم مختصر',
                                'extended' => 'حجم موسع',
                            ])
                            ->required()
                            ->default('brief'),

                        // المراجع
                        Select::make('has_references')
                            ->label('المراجع في آخر الدرس')
                            ->options([
                                '0' => 'بدون مراجع',
                                '1' => 'مع مراجع',
                            ])
                            ->required()
                            ->default('1'),

                        // اللغة
                        Select::make('language')
                            ->label('لغة الدرس')
                            ->options([
                                'ar' => 'العربية',
                                'fr' => 'الفرنسية',
                                'en' => 'الإنجليزية',
                            ])
                            ->required()
                            ->default('ar'),
                    ]),
                ]),

            // حقول مخفية
            Hidden::make('user_id')->default(fn () => auth()->id()),
            Hidden::make('status')->default('draft'),
        ]);
    }
}