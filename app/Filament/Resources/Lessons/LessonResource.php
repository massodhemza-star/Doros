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
                                        .custom-lesson-view { line-height: 1.8; font-size: 16px; color: #374151; font-family: Tahoma, Arial, sans-serif; }
                                        .custom-lesson-view h1, .custom-lesson-view h2, .custom-lesson-view h3 { font-weight: bold; margin-top: 1.5em; margin-bottom: 0.5em; color: #111827; }
                                        .custom-lesson-view h1 { font-size: 1.8rem; border-bottom: 2px solid #10b981; padding-bottom: 10px; color: #047857; text-align: center; }
                                        .custom-lesson-view h2 { font-size: 1.4rem; color: #059669; border-right: 4px solid #10b981; padding-right: 10px; }
                                        .custom-lesson-view h3 { font-size: 1.2rem; }
                                        .custom-lesson-view table { width: 100%; border-collapse: collapse; margin: 1.5em 0; background-color: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
                                        .custom-lesson-view th, .custom-lesson-view td { border: 1px solid #d1d5db; padding: 12px 15px; text-align: right; }
                                        .custom-lesson-view th { background-color: #f3f4f6; font-weight: bold; color: #1f2937; }
                                        .custom-lesson-view tr:nth-child(even) { background-color: #f9fafb; }
                                        .custom-lesson-view ul, .custom-lesson-view ol { padding-right: 25px; margin: 1em 0; }
                                        .custom-lesson-view li { margin-bottom: 0.5em; list-style-type: disc; }
                                        .custom-lesson-view p { margin-bottom: 1em; text-align: justify; }
                                        .custom-lesson-view strong { font-weight: bold; color: #111827; }
                                        
                                        /* دعم الوضع الليلي (Dark Mode) في فلامنت */
                                        .dark .custom-lesson-view { color: #d1d5db; }
                                        .dark .custom-lesson-view h1, .dark .custom-lesson-view h2, .dark .custom-lesson-view h3, .dark .custom-lesson-view strong { color: #f3f4f6; }
                                        .dark .custom-lesson-view h1 { border-bottom-color: #059669; color: #34d399; }
                                        .dark .custom-lesson-view h2 { color: #10b981; border-right-color: #059669; }
                                        .dark .custom-lesson-view table { background-color: #1f2937; box-shadow: none; }
                                        .dark .custom-lesson-view th, .custom-lesson-view td { border-color: #4b5563; }
                                        .dark .custom-lesson-view th { background-color: #374151; color: #f3f4f6; }
                                        .dark .custom-lesson-view tr:nth-child(even) { background-color: #111827; }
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