<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Package;
use App\Models\Subscription;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        // التحقق أولاً: هل هذا المستخدم هو "أستاذ" (رتبة 2)؟
        if ($user->role == 2) {
            
            // البحث عن الباقة المجانية (التي سعرها 0)
            $freePackage = Package::where('price', 0)->first();

            // إذا وجد النظام الباقة المجانية، يقوم بإنشاء اشتراك للأستاذ فوراً
            if ($freePackage) {
                Subscription::create([
                    'user_id' => $user->id,
                    'package_id' => $freePackage->id,
                    'starts_at' => now(),
                    'ends_at' => now()->addDays($freePackage->duration_in_days),
                    'lessons_used_this_month' => 0,
                    'lessons_used_today' => 0,
                    'is_active' => true,
                ]);
            }
        }
    }

    // ... يمكنك ترك باقي الدوال (updated, deleted) فارغة كما هي ...
}