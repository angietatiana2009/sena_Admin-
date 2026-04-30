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

   public function apprentices() {
    return $this->hasMany(Apprentice::class);
}

public function teachers() {
    return $this->belongsToMany(Teacher::class, 'course_teacher');
}

public function area() {
    return $this->belongsTo(Area::class);
}
}