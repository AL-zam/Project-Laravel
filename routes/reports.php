<?php

use App\Http\Controllers\Client\Reports\StockReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('client/reports')
    ->name('client.reports.')
    ->middleware([
        'auth',
        'user.active',
        'client.active',
        'role:Admin Client',
        'client.context',
    ])
    ->group(function () {
        Route::get('/stock', StockReportController::class)
            ->name('stock');
    });
