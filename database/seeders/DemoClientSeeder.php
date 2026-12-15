<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'code' => 'DEMO-A',
                'name' => 'Client Demo A',
                'email' => 'admin.a@sipib.test',
                'admin_name' => 'Admin Client A',
            ],
            [
                'code' => 'DEMO-B',
                'name' => 'Client Demo B',
                'email' => 'admin.b@sipib.test',
                'admin_name' => 'Admin Client B',
            ],
        ];

        foreach ($clients as $data) {
            DB::table('tb_clients')->updateOrInsert(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'address' => 'Alamat Demo',
                    'contact' => '081234567890',
                    'status' => 'Aktif',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $client = DB::table('tb_clients')
                ->where('code', $data['code'])
                ->first();

            DB::table('tb_users')->updateOrInsert(
                ['email' => $data['email']],
                [
                    'client_id' => $client->id,
                    'role' => 'Admin Client',
                    'name' => $data['admin_name'],
                    'password' => Hash::make('password'),
                    'status' => 'Aktif',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
