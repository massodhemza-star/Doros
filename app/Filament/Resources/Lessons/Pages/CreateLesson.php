<?php

namespace App\Filament\Resources\Lessons\Pages; // ✅ صحيح للمدير
use App\Filament\Resources\Lessons\LessonResource; // ✅ صحيح للمدير
use App\Models\Module;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class CreateLesson extends CreateRecord
{
    protected static string $resource = LessonResource::class;

    // ══════════════════════════════════════════
    // زر "توليد الدرس" في الـ Header
    // ══════════════════════════════════════════
    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate_lesson')
                ->label('توليد الدرس بالذكاء الاصطناعي')
                ->icon('heroicon-o-sparkles')
                ->color('success')
                ->size('lg')
                ->requiresConfirmation(false)
                ->action(function () {
                    $this->generateLesson();
                }),
        ];
    }

    // ══════════════════════════════════════════
    // تخصيص زر الحفظ
    // ══════════════════════════════════════════
    protected function getFormActions(): array
    {
        return [
            Action::make('generate_and_save')
                ->label('توليد الدرس')
                ->icon('heroicon-o-sparkles')
                ->color('success')
                ->size('lg')
                ->extraAttributes([
                    'class' => 'w-full py-4 text-lg font-bold',
                    'style' => 'background: linear-gradient(135deg, #10b981, #059669);',
                ])
                ->action(function () {
                    // تحقق من صحة الـ Form
                    $this->form->validate();

                    // احفظ السجل أولاً
                    $this->create();

                    // ثم ولد الدرس
                    $this->generateLesson();
                }),
        ];
    }

    // ══════════════════════════════════════════
    // منطق توليد الدرس عبر Claude AI
    // ══════════════════════════════════════════
// ══════════════════════════════════════════
    // منطق توليد الدرس عبر Google Gemini API (مجاني)
    // ══════════════════════════════════════════
  // ══════════════════════════════════════════
    // منطق توليد الدرس عبر Google Gemini API (محدث)
    // ══════════════════════════════════════════
    protected function generateLesson(): void
    {
        $data = $this->form->getState();
        $record = $this->record;

        // جلب اسم المادة من قاعدة البيانات
        $module = Module::find($data['module_id'] ?? $record?->module_id);
        $moduleName = $module?->name_ar ?? $module?->name_fr ?? 'غير محدد';

        // بناء الـ Prompt
        $prompt = $this->buildPrompt($data, $moduleName);

        try {
            // جلب المفتاح من ملف .env
            $apiKey = env('GEMINI_API_KEY');
            
            // 💡 الرابط واسم الموديل مأخوذان حرفياً من كود curl الخاص بك
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent";

            // إرسال الطلب إلى Google Gemini API
            $response = Http::withHeaders([
                'Content-Type'   => 'application/json',
                'X-goog-api-key' => $apiKey, // ✨ التعديل الأهم: إرسال المفتاح في الهيدر
            ])->timeout(120)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                // استخراج محتوى الدرس
                $content = $response->json('candidates.0.content.parts.0.text');

                // حفظ الملف .md
                if ($record && $content) {
                    $path = 'lessons/lesson_' . $record->id . '.md';
                    Storage::disk('public')->put($path, $content);

                    $record->update([
                        'markdown_path' => $path,
                        'status'        => 'generated',
                    ]);
                }

                // إظهار Modal بالمحتوى (إن وجد)
                $this->dispatch('lesson-generated', content: $content);

                Notification::make()
                    ->title('تم توليد الدرس بنجاح عبر Gemini!')
                    ->success()
                    ->send();
            } else {
                // استخراج رسالة الخطأ
                $errorDetails = $response->json('error.message') ?? $response->status() . ' - ' . $response->body();
                
                Notification::make()
                    ->title('خطأ في التوليد')
                    ->body('السبب: ' . $errorDetails)
                    ->danger()
                    ->persistent()
                    ->send();
            }

        } catch (\Exception $e) {
            Notification::make()
                ->title('خطأ غير متوقع')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    // ══════════════════════════════════════════
    // بناء Prompt ذكي من بيانات الفورم
    // ══════════════════════════════════════════
    protected function buildPrompt(array $data, string $moduleName): string
    {
        $approach = match($data['pedagogical_approach'] ?? 'lesson_flow') {
            'objectives'   => 'بالأهداف',
            'lesson_flow'  => 'بالأغراض وسير الدرس',
            'competencies' => 'بالكفاءات (APC)',
            default        => 'بالأغراض وسير الدرس',
        };

        $trainingType = match($data['training_type'] ?? 'presential') {
            'presential'     => 'حضوري',
            'apprenticeship' => 'تمهين',
            default          => 'حضوري',
        };

        $size = match($data['lesson_size'] ?? 'brief') {
            'extended' => 'موسع ومفصّل',
            'brief'    => 'مختصر وموجز',
            default    => 'مختصر وموجز',
        };

        $language = match($data['language'] ?? 'ar') {
            'ar' => 'العربية',
            'fr' => 'الفرنسية',
            'en' => 'الإنجليزية',
            default => 'العربية',
        };

// ... (بقية الكود السابق)

        $references = ($data['has_references'] ?? '1') === '1'
            ? 'أضف قسم المراجع في نهاية الدرس.'
            : 'لا تضف قسم المراجع.';

        // ✨ تعيين قيم افتراضية قوية لمنع ظهور الأقواس الفارغة
        $teacherName   = $data['teacher_name'] ?? auth()->user()?->name ?? 'الأستاذ';
        $centerName    = $data['center_name'] ?? 'مركز التكوين المهني جعفر شريف اقرور فوكة';
        $specialtyName = $data['specialty_name'] ?? 'إعلام آلي';
        $level         = $data['level'] ?? 'تقني سامي';
        $semester      = $data['semester'] ?? 'غير محدد';
        $academicYear  = $data['academic_year'] ?? date('Y');
        $title         = $data['title'] ?? 'درس جديد';
        $duration      = $data['duration'] ?? 'ساعتان';

        return <<<PROMPT
// ... (بقية الـ Prompt كما هو)
أنت أستاذ خبير في إعداد مذكرات الدروس التربوية الجزائرية للتكوين المهني.

قم بإنشاء مذكرة درس كاملة ومفصلة بصيغة Markdown وفق المعطيات التالية:

## معلومات الدرس
- **الأستاذ:** {$teacherName}
- **المؤسسة:** {$centerName}
- **التخصص:** {$specialtyName}
- **المادة / المقياس:** {$moduleName}
- **المستوى:** {$level}
- **السداسي:** {$semester}
- **السنة الدراسية:** {$academicYear}
- **عنوان الدرس:** {$title}
- **مدة الدرس:** {$duration}

## الإعدادات البيداغوجية
- **المقاربة:** {$approach}
- **نمط التكوين:** {$trainingType}
- **حجم الدرس:** {$size}
- **لغة الدرس:** {$language}

## التعليمات
1. اكتب الدرس كاملاً باللغة {$language}.
2. اتبع مقاربة {$approach} في هيكلة الدرس.
3. اجعل الدرس {$size}.
4. {$references}
5. استخدم Markdown احترافياً: عناوين، جداول، قوائم، كود إن لزم.
6. ابدأ بجدول معلومات الدرس ثم المحتوى التعليمي.
7. أضف أسئلة التقييم في النهاية.

اكتب الدرس الآن:
PROMPT;
    }

    // ══════════════════════════════════════════
    // تخصيص عرض الصفحة
    // ══════════════════════════════════════════
    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    public function getTitle(): string
    {
        return 'إنشاء درس جديد';
    }
}