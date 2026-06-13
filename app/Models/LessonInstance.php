<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonInstance extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_title', 
        'module_id', 
        'lesson_block_id', 
        'sort_order', 
        'pedagogical_approach', 
        'created_by'
    ];

    // علاقة الغلاف بالمادة
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    // علاقة الغلاف بالكتلة المعرفية (البنك)
    public function lessonBlock()
    {
        return $this->belongsTo(LessonBlock::class);
    }

    // علاقة الغلاف بالأستاذ الذي قام بتجميعه
    public function professor()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}