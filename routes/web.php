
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

    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

});