<?php

use App\Enums\UserRole;
use App\Http\Controllers\Platform\ClientController;
use App\Http\Controllers\Platform\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('platform')
    ->name('platform.')
    ->middleware(['auth', 'user.active', 'role:'.UserRole::PLATFORM_ADMIN->value])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
        Route::patch('/clients/{client}/status', [ClientController::class, 'updateStatus'])->name('clients.status');
    });
