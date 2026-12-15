<?php

namespace Database\Factories;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

class WarehouseFactory extends Factory
{
    protected $model = Warehouse::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('WH-####'),
            'name' => 'Gudang ' . fake()->city(),
            'location' => fake()->address(),
            'description' => fake()->sentence(),
            'status' => 'Aktif',
        ];
    }
}
