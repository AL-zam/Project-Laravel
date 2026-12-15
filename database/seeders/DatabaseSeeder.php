<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PlatformAdminSeeder::class,
            DemoClientSeeder::class,
            DemoMasterSeeder::class,
            DemoInventorySeeder::class,
        ]);
    }
}
