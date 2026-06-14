<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            
            // العلاقات
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // 1. المعلومات الأساسية للدرس
            $table->string('title');
            $table->string('duration');
            $table->string('academic_year');
            $table->integer('semester');

            // 2. المحددات البيداغوجية
            $table->string('pedagogical_approach');
            $table->string('training_type');
            $table->string('level');

            // 3. خيارات التوليد
            $table->string('lesson_size');
            $table->boolean('has_references')->default(false);
            $table->string('language')->default('ar');

            // 4. المحتوى والتخزين (تم التعديل)
            $table->string('markdown_path')->nullable(); // سيتم حفظ المسار هنا (مثل: lessen_temp/lesson_1.md)
            $table->string('status')->default('draft');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};