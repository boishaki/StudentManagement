<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\DashboardController;

// Public Route
Route::get('dashboard/', function () {
    return view('dashboard');
});



// Protected CRUD Routes

    Route::resource('student', StudentController::class);
    Route::resource('teacher', TeacherController::class);
    Route::resource('course', CourseController::class);
    Route::resource('enrollment', EnrollmentController::class);
    Route::resource('result', ResultController::class);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/student/search',[StudentController::class, 'Search'])->name('student.search');
    
 


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
