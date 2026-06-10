<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // الأستاذ
            $table->foreignId('package_id')->constrained(); // الباقة المشترك فيها
            $table->timestamp('starts_at'); // بداية الاشتراك
            $table->timestamp('ends_at'); // نهاية الاشتراك
            $table->integer('lessons_used_this_month')->default(0); // الدروس المستهلكة هذا الشهر
            $table->integer('lessons_used_today')->default(0); // الدروس المستهلكة اليوم
            $table->date('last_lesson_date')->nullable(); // تاريخ آخر درس تم توليده (لتصفير العداد اليومي)
            $table->boolean('is_active')->default(true); // حالة الاشتراك الحالي
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};