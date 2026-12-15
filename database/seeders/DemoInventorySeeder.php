<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoInventorySeeder extends Seeder
{
    public function run(): void
    {
        $clients = DB::table('tb_clients')
            ->whereIn('code', ['DEMO-A', 'DEMO-B'])
            ->get();

        foreach ($clients as $client) {
            $clientId = $client->id;

            $admin = DB::table('tb_users')
                ->where('client_id', $clientId)
                ->where('role', 'Admin Client')
                ->first();

            $warehouse = DB::table('tb_warehouses')
                ->where('client_id', $clientId)
                ->where('code', 'WH-UTAMA')
                ->first();

            if (!$admin || !$warehouse) {
                throw new \RuntimeException(
                    "Admin atau gudang utama untuk {$client->code} belum tersedia."
                );
            }

            $category = DB::table('tb_categories')
                ->where('client_id', $clientId)
                ->where('name', 'Elektronik')
                ->first();

            $brand = DB::table('tb_brands')
                ->where('client_id', $clientId)
                ->where('name', 'Umum')
                ->first();

            $unit = DB::table('tb_units')
                ->where('client_id', $clientId)
                ->where('name', 'Unit')
                ->first();

            if (!$category || !$brand || !$unit) {
                throw new \RuntimeException(
                    "Master data untuk {$client->code} belum tersedia."
                );
            }

            $items = [
                [
                    'code' => 'DEMO-BRG-001',
                    'name' => 'Komputer Demo',
                    'quantity' => 25,
                ],
                [
                    'code' => 'DEMO-BRG-002',
                    'name' => 'Printer Demo',
                    'quantity' => 10,
                ],
            ];

            foreach ($items as $itemData) {
                DB::table('tb_items')->updateOrInsert(
                    [
                        'client_id' => $clientId,
                        'code' => $itemData['code'],
                    ],
                    [
                        'category_id' => $category->id,
                        'brand_id' => $brand->id,
                        'unit_id' => $unit->id,
                        'name' => $itemData['name'],
                        'description' => 'Barang contoh SIP-IB',
                        'min_stock' => 5,
                        'status' => 'Aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $item = DB::table('tb_items')
                    ->where('client_id', $clientId)
                    ->where('code', $itemData['code'])
                    ->first();

                DB::table('tb_stock_balances')->updateOrInsert(
                    [
                        'item_id' => $item->id,
                        'warehouse_id' => $warehouse->id,
                    ],
                    [
                        'client_id' => $clientId,
                        'quantity' => $itemData['quantity'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $referenceCode = 'OPEN-' . $client->code . '-' . $itemData['code'];

                DB::table('tb_stock_transactions')->updateOrInsert(
                    [
                        'client_id' => $clientId,
                        'reference_code' => $referenceCode,
                    ],
                    [
                        'item_id' => $item->id,
                        'warehouse_id' => $warehouse->id,
                        'user_id' => $admin->id,
                        'type' => 'OPENING',
                        'quantity' => $itemData['quantity'],
                        'source' => null,
                        'destination' => 'Gudang Utama',
                        'purpose' => 'Stok awal demo',
                        'note' => 'Transaksi pembukaan stok demo',
                        'occurred_at' => now(),
                        'balance_after' => $itemData['quantity'],
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
