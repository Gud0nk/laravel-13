<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Маршруты тока для гостей
Route::middleware('guest')->group(function () {
    Route::get('/register', [\App\Http\Controllers\Web\AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Web\AuthController::class, 'register']);

    Route::get('/login', [\App\Http\Controllers\Web\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Web\AuthController::class, 'login']);
});

//  Маршруты тока для юзеров
Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Web\AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


});
