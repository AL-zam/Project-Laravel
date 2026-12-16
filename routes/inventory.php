<?php

use App\Http\Controllers\Client\Inventory\OpeningStockController;
use App\Http\Controllers\Client\Inventory\StockAdjustmentController;
use App\Http\Controllers\Client\Inventory\StockBalanceController;
use App\Http\Controllers\Client\Inventory\StockInController;
use App\Http\Controllers\Client\Inventory\StockOpnameController;
use App\Http\Controllers\Client\Inventory\StockOpnameDetailController;
use App\Http\Controllers\Client\Inventory\StockOutController;
use App\Http\Controllers\Client\Inventory\StockTransferController;
use Illuminate\Support\Facades\Route;

Route::get('/balances', [StockBalanceController::class, 'index'])->name('balances.index');
Route::get('/balances/warehouse/{warehouse}', [StockBalanceController::class, 'byWarehouse'])->name('balances.warehouse');
Route::get('/balances/item/{item}', [StockBalanceController::class, 'byItem'])->name('balances.item');

Route::get('/opening', [OpeningStockController::class, 'index'])->name('opening.index');
Route::get('/opening/create', [OpeningStockController::class, 'create'])->name('opening.create');
Route::post('/opening', [OpeningStockController::class, 'store'])->name('opening.store');

Route::get('/stock-in', [StockInController::class, 'index'])->name('stock-in.index');
Route::get('/stock-in/create', [StockInController::class, 'create'])->name('stock-in.create');
Route::post('/stock-in', [StockInController::class, 'store'])->name('stock-in.store');
Route::get('/stock-in/{transaction}', [StockInController::class, 'show'])->name('stock-in.show');

Route::get('/stock-out', [StockOutController::class, 'index'])->name('stock-out.index');
Route::get('/stock-out/create', [StockOutController::class, 'create'])->name('stock-out.create');
Route::post('/stock-out', [StockOutController::class, 'store'])->name('stock-out.store');
Route::get('/stock-out/{transaction}', [StockOutController::class, 'show'])->name('stock-out.show');

Route::get('/transfers', [StockTransferController::class, 'index'])->name('transfers.index');
Route::get('/transfers/create', [StockTransferController::class, 'create'])->name('transfers.create');
Route::post('/transfers', [StockTransferController::class, 'store'])->name('transfers.store');
Route::get('/transfers/{transaction}', [StockTransferController::class, 'show'])->name('transfers.show');

Route::get('/adjustments', [StockAdjustmentController::class, 'index'])->name('adjustments.index');
Route::get('/adjustments/create', [StockAdjustmentController::class, 'create'])->name('adjustments.create');
Route::post('/adjustments', [StockAdjustmentController::class, 'store'])->name('adjustments.store');
Route::get('/adjustments/{transaction}', [StockAdjustmentController::class, 'show'])->name('adjustments.show');

Route::get('/opnames', [StockOpnameController::class, 'index'])->name('opnames.index');
Route::get('/opnames/create', [StockOpnameController::class, 'create'])->name('opnames.create');
Route::post('/opnames', [StockOpnameController::class, 'store'])->name('opnames.store');
Route::get('/opnames/{opname}', [StockOpnameController::class, 'show'])->name('opnames.show');
Route::get('/opnames/{opname}/count', [StockOpnameDetailController::class, 'edit'])->name('opnames.count');
Route::put('/opnames/{opname}/details', [StockOpnameDetailController::class, 'update'])->name('opnames.details.update');
Route::post('/opnames/{opname}/confirm', [StockOpnameController::class, 'confirm'])->name('opnames.confirm');
Route::post('/opnames/{opname}/cancel', [StockOpnameController::class, 'cancel'])->name('opnames.cancel');