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
            $table->string('name_ar'); // الاسم بالعربية (مثال: صيانة الحاسوب)
            $table->string('name_fr'); // الاسم بالفرنسية (مثال: Maintenance Informatique)
            
            //  حقول نظام الموافقة والرقابة
            $table->boolean('is_approved')->default(false); // حالة القبول من طرف المدير (افتراضيا غير مقبول)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // الأستاذ الذي أضاف المادة
            
            $table->integer('program_year')->nullable(); // سنة البرنامج البيداغوجي (مثال: 2011 أو 2023)
            $table->string('code')->nullable(); 
            $table->integer('coefficient')->nullable(); 
            $table->integer('hourly_volume')->nullable(); 
            
            $table->foreignId('specialty_id')->constrained('specialties')->cascadeOnDelete();
            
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