<?php

use App\Http\Controllers\Client\Inventory\OpeningStockController;
use App\Http\Controllers\Client\Inventory\StockBalanceController;
use Illuminate\Support\Facades\Route;

Route::get('/balances', [StockBalanceController::class, 'index'])->name('balances.index');
Route::get('/balances/warehouse/{warehouse}', [StockBalanceController::class, 'byWarehouse'])->name('balances.warehouse');
Route::get('/balances/item/{item}', [StockBalanceController::class, 'byItem'])->name('balances.item');

Route::get('/opening', [OpeningStockController::class, 'index'])->name('opening.index');
Route::get('/opening/create', [OpeningStockController::class, 'create'])->name('opening.create');
Route::post('/opening', [OpeningStockController::class, 'store'])->name('opening.store');