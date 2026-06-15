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
        $title    = $data['title'] ?? 'درس جديد';
        $duration = $data['duration'] ?? 'ساعتان';

        return <<<PROMPT
أنت أستاذ خبير في التكوين المهني بالجزائر. اكتب مذكرة درس حول "{$title}" في مقياس "{$moduleName}".
التزم بالهيكلة التالية بدقة:

# الجزء الأول: البطاقة البيداغوجية
- جدول يحتوي على: (التخصص، المادة، الموضوع، المدة: {$duration}).
- الغرض البيداغوجي: (صيغة إجرائية: "في نهاية الدرس سيكون المتربص قادراً على...").
- المساعدات: (قائمة نقطية).

# الجزء الثاني: البطاقة التقنية
- المحتوى العلمي للدرس مقسماً حسب العناصر (تعريف، مكونات، أنواع، إلخ). استخدم جداول للمقارنات.

# الجزء الثالث: سير الدرس (الهيكل الأساسي)
أنشئ جدولاً عريضاً وواضحاً من عمودين: (نشاط الأستاذ) و (نشاط المتربص).
يجب أن يتم توزيع "الأغراض البيداغوجية" داخل هذا الجدول عبر المراحل التالية:
1. **خلق مركز اهتمام:** (التمهيد والربط بالواقع).
2. **عرض مراحل الدرس:** لكل مرحلة من خطة الدرس (I, II, III...)، اكتب داخل الجدول:
   - **الوضع في الصعوبة:** (سؤال الأستاذ).
   - **إجابة المتربص:** (الإجابة المتوقعة).
   - **الشرح والبرهنة:** (ما يقوم به الأستاذ من شرح، مع الإشارة للبطاقة التقنية).
   - **المراقبة الجزئية:** (سؤال تقييمي لكل جزء).
3. **المراقبة العامة:** (تقييم شامل في نهاية الدرس).

اكتب المذكرة بالعربية، واجعل لغة الجدول تربوية ومباشرة.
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