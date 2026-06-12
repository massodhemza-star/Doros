<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('specialties', function (Blueprint $table) {
            $table->id();
            
            // الربط بجدول الشعب (Foreign Key)
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete(); 
            
            // إضافة حقل نمط التكوين وربطه بالجدول الجديد
            $table->foreignId('training_mode_id')->constrained('training_modes')->cascadeOnDelete();
            
            // كود التخصص (مثال: INT0701) - جعلناه فريداً لمنع التكرار
            $table->string('code')->unique(); 
            
            // اسم التخصص (مثال: مستغل معلوماتية)
            $table->string('name'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('specialties');
    }
};
