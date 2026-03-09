<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;

Route::apiResource('users', UserController::class);

Route::apiResource('courses', CourseController::class);

Route::post('/enrollments', [EnrollmentController::class, 'store']);

Route::get('/users/{id}/courses', [UserController::class, 'getCourses']);
