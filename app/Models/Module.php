<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $guarded = [];

    // المادة تتبع لتخصص واحد
    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    // المادة يمكن أن تحتوي على عدة دروس (وثائق)
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}