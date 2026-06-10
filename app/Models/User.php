<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser; // ✨ إضافة هذا السطر
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])] // ✨ إضافة حقل الرتبة هنا
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser // ✨ إضافة implements
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        if (! $this->is_active) {
        return false;
        }   
        // حماية لوحة المدير (رقم 1)
        if ($panel->getId() === 'djaniro00001986') {
            return $this->role === 1;
        }

        // حماية لوحة الأساتذة (رقم 2)
        if ($panel->getId() === 'prof') {
            return $this->role === 2 || $this->role === 1;
        }

        // المتربص (رقم 3) أو أي شخص آخر لا يمكنه الدخول للوحات
        return false;
    }
    // أضف هذه الدالة داخل كلاس User
    public function subscription()
    {
        return $this->hasOne(Subscription::class)->where('is_active', true)->latestOfMany();
    }
}