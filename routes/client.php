<?php

use App\Enums\UserRole;
use App\Http\Controllers\Client\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('client')
    ->name('client.')
    ->middleware(['auth', 'user.active', 'client.active', 'role:'.UserRole::ADMIN_CLIENT->value, 'client.context'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
    });
