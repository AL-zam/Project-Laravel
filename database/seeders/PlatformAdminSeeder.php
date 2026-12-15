<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PlatformAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tb_users')->updateOrInsert(
            ['email' => 'platform@sipib.test'],
            [
                'client_id' => null,
                'role' => 'Admin Platform',
                'name' => 'Admin Platform',
                'password' => Hash::make('password'),
                'status' => 'Aktif',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
