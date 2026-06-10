<?php

namespace App\Providers;

use App\Models\User;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;
// ✨ هذا هو المسار الجديد الصحيح المذكور في التوثيق الرسمي للرابط
use BezhanSalleh\LanguageSwitch\LanguageSwitch; 

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // إعدادات الحزمة الرسمية
        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['ar', 'fr']) // اللغات التي نريد دعمها
                ->visible(outsidePanels: true); // إظهار الزر في صفحة الدخول أيضاً
        });

        // ✨ تفعيل المراقب ليراقب جدول المستخدمين
        User::observe(UserObserver::class);
    }
}