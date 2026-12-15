<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoMasterSeeder extends Seeder
{
    public function run(): void
    {
        $clients = DB::table('tb_clients')
            ->whereIn('code', ['DEMO-A', 'DEMO-B'])
            ->get();

        foreach ($clients as $client) {
            $clientId = $client->id;

            $categories = ['Elektronik', 'ATK', 'Perlengkapan'];
            foreach ($categories as $name) {
                DB::table('tb_categories')->updateOrInsert(
                    ['client_id' => $clientId, 'name' => $name],
                    [
                        'description' => 'Kategori demo ' . $name,
                        'status' => 'Aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            $brands = ['Umum', 'Samsung', 'Epson'];
            foreach ($brands as $name) {
                DB::table('tb_brands')->updateOrInsert(
                    ['client_id' => $clientId, 'name' => $name],
                    [
                        'description' => 'Merek demo ' . $name,
                        'status' => 'Aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            $units = [
                ['name' => 'Unit', 'symbol' => 'unit'],
                ['name' => 'Buah', 'symbol' => 'pcs'],
                ['name' => 'Kotak', 'symbol' => 'box'],
            ];

            foreach ($units as $unit) {
                DB::table('tb_units')->updateOrInsert(
                    ['client_id' => $clientId, 'name' => $unit['name']],
                    [
                        'symbol' => $unit['symbol'],
                        'status' => 'Aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            $warehouses = [
                ['code' => 'WH-UTAMA', 'name' => 'Gudang Utama'],
                ['code' => 'WH-CADANGAN', 'name' => 'Gudang Cadangan'],
            ];

            foreach ($warehouses as $warehouse) {
                DB::table('tb_warehouses')->updateOrInsert(
                    ['client_id' => $clientId, 'code' => $warehouse['code']],
                    [
                        'name' => $warehouse['name'],
                        'location' => 'Lokasi demo',
                        'description' => 'Gudang demo SIP-IB',
                        'status' => 'Aktif',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
