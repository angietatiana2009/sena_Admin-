<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseTeacher extends Model
{
    protected $fillable = [
        'course_id',
        'teacher_id'
    ];

    // Relación: un registro pertenece a un curso
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

}