<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingCenter extends Model
{
    protected $fillable = [
        'name',
        'location'
    ];

    // Relación: un centro de formación tiene muchos profesores
    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    
    }
 
    public function courses()
   {
    return $this->hasMany(Course::class);
    }
}