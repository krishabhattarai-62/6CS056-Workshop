<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes for guests
Route::middleware('guest')->group(function () {

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate']);

});

// Routes for authenticated users
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course Search Route (Workshop 5)
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Course routes
    Route::resource('courses', CourseController::class);

    // Student Data Route (Workshop 5)
    Route::get(
        'students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    // Student routes
    Route::resource('students', StudentController::class);

});
