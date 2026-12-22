<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Models\Project;

Route::get('/', [ProjectController::class, 'home']);

Route::get('/project', [ProjectController::class, 'index']);
Route::get('/project/{code}', [ProjectController::class, 'show']);

Route::get('/lecturers', [LecturerController::class, 'index']);
Route::get('/lecturers/{id}', [LecturerController::class, 'show']);

Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{code}', [CourseController::class, 'show']);

Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/{code}', [StudentController::class, 'show']);

Route::get('/contacts', [ProjectController::class, 'contact']);