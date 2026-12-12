<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {

    // Student Data Route for Fetch API, Search and Pagination
    Route::get(
        'students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    // Student Resource Routes
    Route::resource('students', StudentController::class);

    // Course Search Route
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Course Resource Routes
    Route::resource('courses', CourseController::class);

});
