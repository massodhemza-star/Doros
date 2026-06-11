<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    // السماح بالإدخال الجماعي لجميع الحقول
    protected $guarded = [];

    /**
     * العلاقة: الشعبة تحتوي على عدة تخصصات
     */
    public function specialties()
    {
        return $this->hasMany(Specialty::class);
    }
}