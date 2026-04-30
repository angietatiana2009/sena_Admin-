<?php

use Illuminate\Support\Facades\Route;
// Importamos los controladores que vimos en tus archivos
use App\Http\Controllers\ApprenticeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TrainingCenterController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\ComputerController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas automáticas para tus modelos
Route::resource('apprentices', ApprenticeController::class);
Route::resource('courses', CourseController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('centers', TrainingCenterController::class);
Route::resource('areas', AreaController::class);
Route::resource('computers', ComputerController::class);