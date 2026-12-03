<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('inicio');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/panel', [DashboardController::class, 'index'])
    ->name('dashboard');
    
    Route::get('/acerca', [DashboardController::class, 'acerca'])
    ->name('acerca');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});