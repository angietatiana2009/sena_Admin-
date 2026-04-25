<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_number',
        'day',
        'area_id',
        'training_center_id'
    ];

    // Relación: un curso pertenece a un área
    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}