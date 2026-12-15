<?php

// Menu client dipetakan ke route permanen (lihat docs/architecture/ROUTE_MAP.md).
// Selama route permanen belum terdaftar di routes/client.php, sidebar otomatis fallback ke preview.client.module.

return [
    'per_page' => 15,

    'roles' => [
        'platform' => 'Admin Platform',
        'client' => 'Admin Client',
    ],

    'client_menus' => [
        [
            'heading' => 'Master Data',
            'items' => [
                [
                    'key' => 'categories',
                    'initial' => 'KT',
                    'label' => 'Kategori Barang',
                    'route' => 'client.master.categories.index',
                    'active_pattern' => 'client.master.categories.*',
                ],
                [
                    'key' => 'units',
                    'initial' => 'ST',
                    'label' => 'Satuan Barang',
                    'route' => 'client.master.units.index',
                    'active_pattern' => 'client.master.units.*',
                ],
                [
                    'key' => 'brands',
                    'initial' => 'MR',
                    'label' => 'Merek Barang',
                    'route' => 'client.master.brands.index',
                    'active_pattern' => 'client.master.brands.*',
                ],
                [
                    'key' => 'items',
                    'initial' => 'BR',
                    'label' => 'Data Barang',
                    'route' => 'client.master.items.index',
                    'active_pattern' => 'client.master.items.*',
                ],
            ],
        ],
        [
            'heading' => 'Gudang & Inventaris',
            'items' => [
                [
                    'key' => 'warehouses',
                    'initial' => 'GD',
                    'label' => 'Gudang',
                    'route' => 'client.inventory.warehouses.index',
                    'active_pattern' => 'client.inventory.warehouses.*',
                ],
                [
                    'key' => 'balances',
                    'initial' => 'SG',
                    'label' => 'Stok per Gudang',
                    'route' => 'client.inventory.balances.index',
                    'active_pattern' => 'client.inventory.balances.*',
                ],
                [
                    'key' => 'opening',
                    'initial' => 'SA',
                    'label' => 'Stok Awal',
                    'route' => 'client.inventory.opening.index',
                    'active_pattern' => 'client.inventory.opening.*',
                ],
                [
                    'key' => 'stock-in',
                    'initial' => 'BM',
                    'label' => 'Barang Masuk',
                    'route' => 'client.inventory.stock-in.index',
                    'active_pattern' => 'client.inventory.stock-in.*',
                ],
                [
                    'key' => 'stock-out',
                    'initial' => 'BK',
                    'label' => 'Barang Keluar',
                    'route' => 'client.inventory.stock-out.index',
                    'active_pattern' => 'client.inventory.stock-out.*',
                ],
                [
                    'key' => 'transfers',
                    'initial' => 'TF',
                    'label' => 'Transfer Gudang',
                    'route' => 'client.inventory.transfers.index',
                    'active_pattern' => 'client.inventory.transfers.*',
                ],
                [
                    'key' => 'adjustments',
                    'initial' => 'AJ',
                    'label' => 'Penyesuaian Stok',
                    'route' => 'client.inventory.adjustments.index',
                    'active_pattern' => 'client.inventory.adjustments.*',
                ],
                [
                    'key' => 'opnames',
                    'initial' => 'OP',
                    'label' => 'Stock Opname',
                    'route' => 'client.inventory.opnames.index',
                    'active_pattern' => 'client.inventory.opnames.*',
                ],
                [
                    'key' => 'history',
                    'initial' => 'RW',
                    'label' => 'Riwayat Stok',
                    'route' => 'client.inventory.history.index',
                    'active_pattern' => 'client.inventory.history.*',
                ],
                [
                    'key' => 'monitoring',
                    'initial' => 'MN',
                    'label' => 'Stok Minimum',
                    'route' => 'client.inventory.monitoring.index',
                    'active_pattern' => 'client.inventory.monitoring.*',
                ],
            ],
        ],
        [
            'heading' => 'Laporan & Akun',
            'items' => [
                [
                    'key' => 'report-stock',
                    'initial' => 'LS',
                    'label' => 'Laporan Stok',
                    'route' => 'client.reports.stock',
                    'active_pattern' => 'client.reports.stock',
                ],
                [
                    'key' => 'report-movements',
                    'initial' => 'LM',
                    'label' => 'Laporan Masuk/Keluar',
                    'route' => 'client.reports.movements',
                    'active_pattern' => 'client.reports.movements',
                ],
                [
                    'key' => 'report-history',
                    'initial' => 'LR',
                    'label' => 'Riwayat Barang',
                    'route' => 'client.reports.item-history',
                    'active_pattern' => 'client.reports.item-history',
                ],
                [
                    'key' => 'report-warehouses',
                    'initial' => 'LG',
                    'label' => 'Stok & Transfer Gudang',
                    'route' => 'client.reports.warehouses',
                    'active_pattern' => 'client.reports.warehouses',
                ],
                [
                    'key' => 'account',
                    'initial' => 'AK',
                    'label' => 'Akun Saya',
                    'route' => 'client.account.edit',
                    'active_pattern' => 'client.account.*',
                ],
            ],
        ],
    ],
];
