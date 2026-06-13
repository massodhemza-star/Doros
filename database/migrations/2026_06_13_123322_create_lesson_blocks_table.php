<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('sub_title'); // العنوان الفرعي للفقرة
            $table->longText('content'); // محتوى الفقرة (HTML شامل روابط الصور)
            
            // تصنيفات إضافية لتسهيل البحث والاستدعاء
            $table->enum('content_length', ['short', 'medium', 'long'])->default('medium');
            $table->enum('pedagogical_approach', ['universal', 'APC', 'APO'])->default('universal');
            
            // لمعرفة من أنشأ الكتلة (null يعني تم توليدها بالنظام)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_blocks');
    }
};
