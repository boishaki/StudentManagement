<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ResultController;

// Public Route
Route::get('dashboard/', function () {
    return view('dashboard');
});
Route::get('/feature', function () {
    return view('feature');
});


// Protected CRUD Routes

    Route::resource('student', StudentController::class);
    Route::resource('teacher', TeacherController::class);
    Route::resource('course', CourseController::class);
    Route::resource('enrollment', EnrollmentController::class);
    Route::resource('result', ResultController::class);
    Route::get('/student/search', [StudentController::class, 'search'])->name('student.search');

