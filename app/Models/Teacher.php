<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'email',
        'area_id',
        'training_center_id'
    ];

    public function courses() {
    return $this->belongsToMany(Course::class, 'course_teacher');
}

public function trainingCenter() {
    return $this->belongsTo(TrainingCenter::class, 'training_center_id');
}

}