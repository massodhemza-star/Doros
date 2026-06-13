<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_title', 
        'content', 
        'content_length', 
        'pedagogical_approach', 
        'created_by'
    ];

    // علاقة الكتلة بالأغلفة التي استخدمتها (علاقة واحد إلى متعدد)
    public function lessonInstances()
    {
        return $this->hasMany(LessonInstance::class);
    }

    // علاقة الكتلة بالمستخدم الذي أنشأها
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}