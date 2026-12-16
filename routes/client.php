<?php

use App\Enums\UserRole;
use App\Http\Controllers\Client\AccountController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\Inventory\WarehouseController;
use App\Http\Controllers\Client\Master\BrandController;
use App\Http\Controllers\Client\Master\CategoryController;
use App\Http\Controllers\Client\Master\ItemController;
use App\Http\Controllers\Client\Master\UnitController;
use Illuminate\Support\Facades\Route;

Route::prefix('client')
    ->name('client.')
    ->middleware(['auth', 'user.active', 'client.active', 'role:'.UserRole::ADMIN_CLIENT->value, 'client.context'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account', [AccountController::class, 'update'])->name('account.update');

        Route::prefix('master')->name('master.')->group(function (): void {
            Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
            Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
            Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
            Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
            Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
            Route::patch('/categories/{category}/status', [CategoryController::class, 'toggleStatus'])->name('categories.status');

            Route::get('/units', [UnitController::class, 'index'])->name('units.index');
            Route::get('/units/create', [UnitController::class, 'create'])->name('units.create');
            Route::post('/units', [UnitController::class, 'store'])->name('units.store');
            Route::get('/units/{unit}/edit', [UnitController::class, 'edit'])->name('units.edit');
            Route::put('/units/{unit}', [UnitController::class, 'update'])->name('units.update');
            Route::patch('/units/{unit}/status', [UnitController::class, 'toggleStatus'])->name('units.status');

            Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
            Route::get('/brands/create', [BrandController::class, 'create'])->name('brands.create');
            Route::post('/brands', [BrandController::class, 'store'])->name('brands.store');
            Route::get('/brands/{brand}/edit', [BrandController::class, 'edit'])->name('brands.edit');
            Route::put('/brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
            Route::patch('/brands/{brand}/status', [BrandController::class, 'toggleStatus'])->name('brands.status');

            Route::get('/items', [ItemController::class, 'index'])->name('items.index');
            Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
            Route::post('/items', [ItemController::class, 'store'])->name('items.store');
            Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
            Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
            Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
            Route::patch('/items/{item}/status', [ItemController::class, 'toggleStatus'])->name('items.status');
        });

        Route::prefix('inventory')->name('inventory.')->group(function (): void {
            Route::get('/warehouses', [WarehouseController::class, 'index'])->name('warehouses.index');
            Route::get('/warehouses/create', [WarehouseController::class, 'create'])->name('warehouses.create');
            Route::post('/warehouses', [WarehouseController::class, 'store'])->name('warehouses.store');
            Route::get('/warehouses/{warehouse}', [WarehouseController::class, 'show'])->name('warehouses.show');
            Route::get('/warehouses/{warehouse}/edit', [WarehouseController::class, 'edit'])->name('warehouses.edit');
            Route::put('/warehouses/{warehouse}', [WarehouseController::class, 'update'])->name('warehouses.update');
            Route::patch('/warehouses/{warehouse}/status', [WarehouseController::class, 'toggleStatus'])->name('warehouses.status');

            require __DIR__.'/inventory.php';
        });
    });
