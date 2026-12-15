<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockTransactionFactory extends Factory
{
    protected $model = StockTransaction::class;

    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'warehouse_id' => Warehouse::factory(),
            'user_id' => User::factory(),
            'type' => 'OPENING',
            'quantity' => fake()->randomFloat(2, 1, 100),
            'reference_code' => fake()->unique()->bothify('TRX-#####'),
            'source' => null,
            'destination' => null,
            'purpose' => 'Stok awal',
            'note' => null,
            'occurred_at' => now(),
            'balance_after' => 100,
        ];
    }
}
