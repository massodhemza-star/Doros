<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_instances', function (Blueprint $table) {
            $table->id();
            $table->string('lesson_title'); // العنوان الرئيسي للدرس
            
            // ربط الدرس بالمادة وبكتلة معرفية محددة
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('lesson_block_id')->constrained('lesson_blocks')->cascadeOnDelete();
            
            $table->integer('sort_order')->default(0); // الترتيب داخل الدرس
            $table->enum('pedagogical_approach', ['APC', 'APO'])->default('APC'); // المقاربة المعتمدة في هذا الدرس
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // الأستاذ صاحب الدرس
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_instances');
    }
};