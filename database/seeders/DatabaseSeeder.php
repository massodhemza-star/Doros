<?php

namespace Database\Seeders;

// use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // تم تعطيل إنشاء المستخدم الافتراضي لتجنب أخطاء التكرار
        // User::factory(10)->create();

        /* User::factory()->create([
             'name' => 'Test User',
             'email' => 'test@example.com',
         ]); */

        // 🌟 استدعاء ملفات الـ Seeders بالترتيب الصحيح
        $this->call([
            // 1. إضافة الشعب أولاً (مهم جداً لتجنب أخطاء المفاتيح الأجنبية)
            BranchSeeder::class,

            // 2. إضافة التخصصات بمختلف أنماطها
            SpecialtySeeder::class,               // التخصصات العامة
            QualifianteSpecialtySeeder::class,    // التخصصات التأهيلية
            ApprentissageSpecialtySeeder::class,  // تخصصات التمهين
        ]);
    }
}