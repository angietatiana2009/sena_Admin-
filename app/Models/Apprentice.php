<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apprentice extends Model
{
    protected $fillable = [
        'name',
        'email',
        'cell_number',
        'course_id',
        'computer_id'
    ];

    // Relación: un aprendiz pertenece a un curso
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relación: un aprendiz usa un computador
    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }
}
