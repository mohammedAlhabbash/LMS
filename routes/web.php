<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\frontend\FrontVeiwController;
use App\Http\Controllers\frontend\UserDashboardController;
use App\Http\Controllers\frontend\InstructorDashboardController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::group(['middleware' => ['auth', 'verified', 'check_role:student'], 'prefix' => 'student', 'as' => 'student.'], function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
});
Route::group(['middleware' => ['auth', 'verified', 'check_role:instructor'], 'prefix' => 'instructor', 'as' => 'instructor.'], function () {
    Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');
});

Route::get('/', [FrontVeiwController::class, 'index']);

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
