<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Welcome
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'role:admin'])
  ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Student Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:student'])->group(function () {

    Route::get('/student-dashboard', [StudentDashboardController::class, 'dashboard'])
        ->name('student.dashboard');

    Route::get('/student/courses', [StudentDashboardController::class, 'courses'])
        ->name('student.courses');

    Route::get('/student/attendance', [StudentDashboardController::class, 'attendance'])
        ->name('student.attendance');
});

/*
|--------------------------------------------------------------------------
| Teacher Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:teacher'])->group(function () {

    Route::get('/teacher-dashboard', [TeacherDashboardController::class, 'dashboard'])
        ->name('teacher.dashboard');

    Route::get('/teacher/courses', [TeacherDashboardController::class, 'courses'])
        ->name('teacher.courses');

    Route::get('/teacher/students', [TeacherDashboardController::class, 'students'])
        ->name('teacher.students');

    Route::get('/teacher/attendance', [TeacherDashboardController::class, 'attendance'])
        ->name('teacher.attendance');
});

/*
|--------------------------------------------------------------------------
| Admin Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

    Route::resource('attendances', AttendanceController::class);
});

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';