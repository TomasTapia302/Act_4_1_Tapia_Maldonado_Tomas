<?php

use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\TutorController;
use Illuminate\Support\Facades\Route;

// Rutas publicas
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/tutors', [TutorController::class, 'index']);
