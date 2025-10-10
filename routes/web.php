<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Route (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('register', [RegisteredUserController::class, 'store']);

// Redirect /home to /dashboard
Route::get('/home', function () {
    return redirect()->route('dashboard');
});

// Protected Routes (All logged-in users)
Route::middleware(['auth'])->group(function () {

    // Dashboard accessible by all logged-in users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resources accessible by all logged-in users
    Route::resource('student', StudentController::class);
    Route::resource('teacher', TeacherController::class);
    Route::resource('course', CourseController::class);
    Route::resource('enrollment', EnrollmentController::class);
    Route::resource('result', ResultController::class);

});
