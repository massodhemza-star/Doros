<?php



namespace App\Filament\Resources\Lessons\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\Hidden;

class LessonForm

{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // التقاط معرّف الأستاذ (User ID) تلقائياً في الخلفية
                Hidden::make('user_id')
                    ->default(auth()->id())
                    ->required(),

                // القسم الأول: المحددات البيداغوجية
                Section::make('المحددات البيداغوجية')
                    ->description('اختر المقاربة ونمط التكوين')
                    ->schema([
                        ToggleButtons::make('pedagogical_approach')
                            ->label('إختر المقاربة البيداغوجية')
                            ->options([
                                'objectives' => 'بالأهداف',
                                'flow' => 'بالأغراض / سير الدرس',
                                'apc' => 'بالكفاءات (APC)',
                            ])
                            ->colors([
                                'objectives' => 'info',
                                'flow' => 'danger',
                                'apc' => 'success',
                            ])
                            ->inline()
                            ->required(),

                        ToggleButtons::make('training_type')
                            ->label('نمط التكوين')
                            ->options([
                                'residential' => 'حضوري',
                                'apprenticeship' => 'تمهين',
                            ])
                            ->inline()
                            ->required(),
                    ])->columns(1),

                // القسم الثاني: تفاصيل الدرس والمادة
                Section::make('معلومات الدرس')
                    ->schema([
                        Grid::make(2)->schema([
                          Select::make('module_id')
    ->label('المادة / المقياس')
    ->relationship('module', 'name_ar') // 🌟 تم التعديل هنا إلى name_ar
    ->searchable()
    ->preload()
    ->required(),

                            Select::make('level')
                                ->label('المستوى')
                                ->options([
                                    'تأهيلي' => 'تأهيلي',
                                    'CAP' => 'شهادة الكفاءة المهنية (CAP)',
                                    'CMP' => 'شهادة التحكم المهني (CMP)',
                                    'BT' => 'تقني (BT)',
                                    'BTS' => 'تقني سامي (BTS)',
                                    'TS' => 'تقني سامي (TS)',
                                ])
                                ->required(),

                            Select::make('semester')
                                ->label('السداسي')
                                ->options([
                                    1 => 'السداسي 1',
                                    2 => 'السداسي 2',
                                    3 => 'السداسي 3',
                                    4 => 'السداسي 4',
                                    5 => 'السداسي 5',
                                    6 => 'السداسي 6',
                                ])
                                ->required(),

                            TextInput::make('academic_year')
                                ->label('السنة الدراسية')
                                ->default(date('Y') . '/' . (date('Y') + 1))
                                ->required(),

                            TextInput::make('title')
                                ->label('عنوان الدرس')
                                ->required()
                                ->columnSpanFull(),

                            TextInput::make('duration')
                                ->label('مدة الدرس')
                                ->placeholder('مثال: 2سا')
                                ->required(),
                        ]),
                    ]),

                // القسم الثالث: خيارات إضافية (توجيهات للذكاء الاصطناعي)
                Section::make('خيارات إضافية للمولد الذكي')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('lesson_size')
                                ->label('حجم الدرس')
                                ->options([
                                    'extended' => 'حجم موسع',
                                    'brief' => 'حجم مختصر',
                                ])
                                ->required(),

                            Select::make('has_references')
                                ->label('المراجع في آخر الدرس')
                                ->options([
                                    0 => 'بدون مراجع',
                                    1 => 'مع مراجع',
                                ])
                                ->required(),

                            Select::make('language')
                                ->label('لغة الدرس')
                                ->options([
                                    'ar' => 'العربية',
                                    'fr' => 'الفرنسية',
                                    'en' => 'الإنجليزية',
                                ])
                                ->default('ar')
                                ->required(),
                        ])
                    ]),
            ]);
    }
}