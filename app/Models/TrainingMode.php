<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingMode extends Model
{
    protected $fillable = ['name'];

    public function specialties()
    {
        return $this->hasMany(Specialty::class);
    }
}