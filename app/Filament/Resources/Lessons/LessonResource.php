<?php

namespace App\Filament\Resources\Lessons;

// ✅ استدعاء الصفحات الخاصة بالمدير
use App\Filament\Resources\Lessons\Pages\CreateLesson;
use App\Filament\Resources\Lessons\Pages\EditLesson;
use App\Filament\Resources\Lessons\Pages\ListLessons;
use App\Filament\Resources\Lessons\Pages\ViewLesson;

// ✅ استدعاء الفورم والجدول من مجلد الأستاذ
use App\Filament\Prof\Resources\Lessons\Schemas\LessonForm;
use App\Filament\Prof\Resources\Lessons\Tables\LessonsTable;

use App\Models\Lesson;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;

// ✨ تحديث استدعاءات البنية التحتية لـ Filament v5
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    // ✨ التسمية الخاصة بالمدير
    protected static ?string $navigationLabel = 'إدارة الدروس';
    protected static ?string $modelLabel      = 'درس';
    protected static ?string $pluralModelLabel = 'الدروس';

    // ❌ تم حذف دالة getEloquentQuery لكي يرى المدير كل الدروس في المنصة

    public static function form(Schema $schema): Schema
    {
        return LessonForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LessonsTable::configure($table);
    }

    // ✨ دالة infolist المصححة والمتوافقة مع إصدار Filament v5 القياسي
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('معلومات المذكرة التربوية')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('title')->label('عنوان الدرس')
                            ->size('lg')
                            ->weight('bold'),
                        TextEntry::make('status')
                            ->label('حالة التوليد')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'generated' => 'success',
                                'pending'   => 'warning',
                                default     => 'gray',
                            }),
                    ]),

                Section::make('المحتوى التعليمي (مذكرة الدرس)')
                    ->schema([
TextEntry::make('markdown_path')
                            ->hiddenLabel() // ✨ إخفاء كلمة Markdown path المزعجة في الأعلى
                            ->formatStateUsing(function ($state) {
                                if ($state && Storage::disk('public')->exists($state)) {
                                    $markdownContent = Storage::disk('public')->get($state);
                                    $html = Str::markdown($markdownContent);
                                    
                                    // ✨ كود CSS مخصص ومصمم خصيصاً للمذكرات التربوية الجزائرية (يدعم الوضع الفاتح والليلي)
                                   $customCss = '
                                    <style>
                                        .custom-lesson-view { line-height: 1.8; font-size: 16px; color: #1f2937; font-family: "Sakkal Majalla", "Traditional Arabic", Tahoma, sans-serif; }
                                        
                                        /* تنسيق العناوين الرئيسية للأجزاء الثلاثة */
                                        .custom-lesson-view h1 { 
                                            font-size: 1.6rem; 
                                            background-color: #f3f4f6; 
                                            border-right: 5px solid #2563eb; 
                                            padding: 10px 15px; 
                                            color: #1e3a8a; 
                                            margin-top: 2em; 
                                            margin-bottom: 1em;
                                            page-break-before: always; /* يفصل الأجزاء في صفحات مستقلة عند الطباعة */
                                        }
                                        .custom-lesson-view h1:first-child { page-break-before: avoid; }
                                        
                                        .custom-lesson-view h2 { font-size: 1.3rem; color: #1d4ed8; font-weight: bold; margin-top: 1.5em; text-decoration: underline; }
                                        
                                        /* تنسيق جداول البطاقة البيداغوجية والسيرورة */
                                        .custom-lesson-view table { width: 100%; border-collapse: collapse; margin: 1.5em 0; background-color: #ffffff; }
                                        .custom-lesson-view th, .custom-lesson-view td { border: 2px solid #000000; padding: 10px; text-align: right; vertical-align: top; }
                                        .custom-lesson-view th { background-color: #e5e7eb; font-weight: bold; text-align: center; font-size: 1.1rem; }
                                        
                                        .custom-lesson-view p { margin-bottom: 0.8em; text-align: justify; }
                                        .custom-lesson-view hr { border: 1px dashed #cbd5e1; margin: 2em 0; }
                                        
                                        /* دعم الوضع الليلي */
                                        .dark .custom-lesson-view { color: #e5e7eb; }
                                        .dark .custom-lesson-view h1 { background-color: #1e40af; color: #ffffff; border-right-color: #60a5fa; }
                                        .dark .custom-lesson-view h2 { color: #60a5fa; }
                                        .dark .custom-lesson-view table { background-color: transparent; }
                                        .dark .custom-lesson-view th, .dark .custom-lesson-view td { border-color: #4b5563; }
                                        .dark .custom-lesson-view th { background-color: #374151; }
                                    </style>
                                    ';

                                    // دمج الـ CSS مع محتوى الـ HTML داخل حاوية مضبوطة الاتجاه
                                    return new HtmlString($customCss . '<div class="custom-lesson-view" dir="rtl">' . $html . '</div>');
                                }
                                
                                return new HtmlString('<span class="text-danger-600">لم يتم توليد محتوى هذا الدرس بعد أو أن الملف مفقود.</span>');
                            })
                            ->html()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListLessons::route('/'),
            'create' => CreateLesson::route('/create'),
            'view'   => ViewLesson::route('/{record}'),
            'edit'   => EditLesson::route('/{record}/edit'),
        ];
    }
}