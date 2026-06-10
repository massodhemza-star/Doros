<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الباقة (مجاني، أساسي...)
            $table->decimal('price', 8, 2)->default(0); // السعر
            $table->integer('monthly_lesson_limit'); // الحد الأقصى للدروس في الشهر
            $table->integer('daily_lesson_limit')->nullable(); // الحد الأقصى للدروس في اليوم (إن وجد)
            $table->integer('duration_in_days')->default(30); // مدة الباقة بالأيام (30 للشهرية، 365 للسنوية)
            $table->boolean('is_active')->default(true); // تفعيل/تعطيل الباقة
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};