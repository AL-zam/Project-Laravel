<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterClientController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('public.login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('public.login.submit');

    Route::get('/register', [RegisterClientController::class, 'show'])->name('public.register');
    Route::post('/register', [RegisterClientController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('public.register.submit');
});

Route::post('/logout', LogoutController::class)
    ->middleware('auth')
    ->name('public.logout');
