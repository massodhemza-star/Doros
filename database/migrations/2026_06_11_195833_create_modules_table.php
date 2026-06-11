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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            
            // الربط بجدول التخصصات (Foreign Key)
            $table->foreignId('specialty_id')->constrained()->cascadeOnDelete(); 
            
            // اسم المادة / المقياس (مثال: بيئة العمل)
            $table->string('name'); 
            
            // طبعة البرنامج (مثال: 2011 أو 2023)
            $table->string('program_version'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
