<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar', 
        'name_fr', 
        'program_year', 
        'code', 
        'coefficient', 
        'hourly_volume', 
        'specialty_id'
    ];

    // علاقة المادة بأغلفة الدروس التابعة لها (علاقة واحد إلى متعدد)
    public function lessonInstances()
    {
        return $this->hasMany(LessonInstance::class);
    }

    // ملاحظة: إذا كان لديك موديل للتخصص Specialty، اترك هذه العلاقة
     public function specialty()
     {
         return $this->belongsTo(Specialty::class);
     }
}