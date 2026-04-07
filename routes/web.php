<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/courses-trashed', [CourseController::class, 'trashed'])
    ->name('courses.trashed');

Route::post('/courses/{id}/restore', [CourseController::class, 'restore'])
    ->name('courses.restore');

Route::resource('courses', CourseController::class);

Route::resource('courses.lessons', LessonController::class)
    ->except(['show']);

Route::get('/enrollments/create', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

Route::post('/enrollments', [EnrollmentController::class, 'store'])
    ->name('enrollments.store');

Route::get('/courses/{course}/enrollments', [EnrollmentController::class, 'index'])
    ->name('courses.enrollments.index');
