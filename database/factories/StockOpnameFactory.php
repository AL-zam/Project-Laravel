<?php

namespace Database\Factories;

use App\Models\StockOpname;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockOpnameFactory extends Factory
{
    protected $model = StockOpname::class;

    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'user_id' => User::factory(),
            'code' => fake()->unique()->bothify('OPN-#####'),
            'opname_date' => now()->toDateString(),
            'status' => 'draft',
            'note' => null,
            'confirmed_at' => null,
        ];
    }
}
