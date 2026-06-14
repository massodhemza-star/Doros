<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    // السماح بإدخال البيانات في جميع الحقول
    protected $guarded = [];

    // علاقة الدرس بالمادة (المقياس)
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    // علاقة الدرس بالأستاذ المنشئ
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}