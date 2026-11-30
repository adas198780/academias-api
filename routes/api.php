<?php

use App\Http\Controllers\AcademyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes (no token needed)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/academy/{academy}/courses', [AcademyController::class, 'courses']);

// Protected routes (token required)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('academies', AcademyController::class);
    Route::apiResource('courses', CourseController::class);

    Route::get('/course/{course}/students', [CourseController::class, 'students']);
    Route::post('/courses/{course}/enroll/{student}', [CourseController::class, 'enroll']);
    Route::delete('/courses/{course}/unenroll/{student}', [CourseController::class, 'unenroll']);
});