<?php

use App\Enums\UserRole;
use App\Http\Controllers\Platform\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('platform')
    ->name('platform.')
    ->middleware(['auth', 'user.active', 'role:'.UserRole::PLATFORM_ADMIN->value])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
    });
