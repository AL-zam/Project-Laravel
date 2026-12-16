
<?php

use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Platform\DashboardController as PlatformDashboardController;
use App\Http\Controllers\PublicSite\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('public.home');
Route::redirect('/home', '/')->name('home');

if (app()->environment(['local', 'testing'])) {
    Route::prefix('preview')->name('preview.')->group(function (): void {

        // Dashboard Platform
        Route::get('/platform', PlatformDashboardController::class)
            ->name('platform');

        Route::view('/platform/clients', 'platform.clients.index')
            ->name('platform.clients');

        // Dashboard Client
        Route::get('/client', ClientDashboardController::class)
            ->name('client');

        // Pengaturan Akun
        Route::get('/client/account', function () {
            return view('client.account.edit');
        })->name('client.account.edit');

        // Data Barang
        Route::get('/client/menu/barang/tambah', function () {
            return view('client.master.items.create');
        })->name('client.items.create');

        Route::get('/client/menu/barang/edit', function () {
            return view('client.master.items.edit');
        })->name('client.items.edit');

        Route::get('/client/menu/barang/detail', function () {
            return view('client.master.items.show');
        })->name('client.items.show');

        // Import Barang
        Route::get('/client/menu/barang/import', function () {
            return view('client.master.items.import');
        })->name('client.items.import');

        // Data Kategori
        Route::get('/client/menu/kategori/tambah', function () {
            return view('client.master.categories.create');
        });

        Route::get('/client/menu/kategori/edit', function () {
            return view('client.master.categories.edit');
        });

        // Laporan
        Route::get('/client/laporan', function () {
            return view('client.reports.index');
        });

        Route::get('/client/laporan/stock', function () {
            return view('client.reports.stock');
        });

        Route::get('/client/laporan/in-out', function () {
            return view('client.reports.in-out');
        });

        Route::get('/client/laporan/item-history', function () {
            return view('client.reports.item-history');
        });

        Route::get('/client/laporan/warehouse-transfer', function () {
            return view('client.reports.warehouse-transfer');
        });

        Route::get('/client/laporan/summary', function () {
            return view('client.reports.summary');
        });

        // Preview Modul Inventory

        // Barang Masuk
        Route::view('/client/inventory/stock-in', 'client.inventory.stock-in.index');
        Route::view('/client/inventory/stock-in/create', 'client.inventory.stock-in.create');
        Route::view('/client/inventory/stock-in/show', 'client.inventory.stock-in.show');

        // Barang Keluar
        Route::view('/client/inventory/stock-out', 'client.inventory.stock-out.index');
        Route::view('/client/inventory/stock-out/create', 'client.inventory.stock-out.create');
        Route::view('/client/inventory/stock-out/show', 'client.inventory.stock-out.show');

        // Transfer Barang
        Route::view('/client/inventory/transfers', 'client.inventory.transfers.index');
        Route::view('/client/inventory/transfers/create', 'client.inventory.transfers.create');
        Route::view('/client/inventory/transfers/show', 'client.inventory.transfers.show');

        // Gudang
        Route::view('/client/inventory/warehouses', 'client.inventory.warehouses.index');
        Route::view('/client/inventory/warehouses/create', 'client.inventory.warehouses.create');
        Route::view('/client/inventory/warehouses/edit', 'client.inventory.warehouses.edit');
        Route::view('/client/inventory/warehouses/show', 'client.inventory.warehouses.show');

        // Penyesuaian Stok
        Route::view('/client/inventory/adjustments', 'client.inventory.adjustments.index');
        Route::view('/client/inventory/adjustments/create', 'client.inventory.adjustments.create');
        Route::view('/client/inventory/adjustments/show', 'client.inventory.adjustments.show');

        // Saldo Stok
        Route::view('/client/inventory/balances', 'client.inventory.balances.index');
        Route::view('/client/inventory/balances/by-item', 'client.inventory.balances.by-item');
        Route::view('/client/inventory/balances/by-warehouse', 'client.inventory.balances.by-warehouse');

        // Stok Menipis
        Route::view('/client/inventory/low-stock', 'client.inventory.low-stock.index');

        // Riwayat Stok
        Route::view('/client/inventory/history', 'client.inventory.history.index');
        Route::view('/client/inventory/history/show', 'client.inventory.history.show');

        // Stok Awal
        Route::view('/client/inventory/opening', 'client.inventory.opening.index');
        Route::view('/client/inventory/opening/create', 'client.inventory.opening.create');

        // Stok Opname
        Route::view('/client/inventory/opnames', 'client.inventory.opnames.index');
        Route::view('/client/inventory/opnames/create', 'client.inventory.opnames.create');
        Route::view('/client/inventory/opnames/count', 'client.inventory.opnames.count');
        Route::view('/client/inventory/opnames/show', 'client.inventory.opnames.show');

        // Menu Client
        Route::get('/client/menu/{key}', function (string $key) {

            if ($key === 'barang') {
                return view('client.master.items.index');
            }

            if ($key === 'kategori') {
                return view('client.master.categories.index');
            }

            $module = collect(config('sipib.client_menus', []))
                ->flatMap(fn (array $section) => $section['items'])
                ->firstWhere('key', $key);

            abort_if($module === null, 404);

            return view('client.preview-module', compact('module'));

        })->where('key', '[a-z0-9-]+')->name('client.module');
    });
}

require __DIR__.'/auth.php';
require __DIR__.'/platform.php';
require __DIR__.'/client.php';
