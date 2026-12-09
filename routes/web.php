
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

/* ---------- HOME ---------- */

Route::get('/', function () {
    return redirect('/students');
});

/* ---------- GUEST ROUTES ---------- */

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister']);

    Route::post('/register', [AuthController::class, 'register']);

});

/* ---------- AUTHENTICATED ROUTES ---------- */

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Student Data Route (must be before resource route)
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student Resource Routes
    Route::resource('students', StudentController::class);

    // Course Search Route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course Resource Routes
    Route::resource('courses', CourseController::class);

});
