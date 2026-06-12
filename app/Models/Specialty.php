<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    protected $guarded = [];

    // التخصص يتبع لشعبة واحدة
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // التخصص يحتوي على عدة مواد (مقاييس)
    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function trainingMode()
    {
        return $this->belongsTo(TrainingMode::class);
    }
}