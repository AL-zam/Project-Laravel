<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockOpnameDetailFactory extends Factory
{
    protected $model = StockOpnameDetail::class;

    public function definition(): array
    {
        $quantity = fake()->randomFloat(2, 1, 100);

        return [
            'opname_id' => StockOpname::factory(),
            'item_id' => Item::factory(),
            'system_quantity' => $quantity,
            'physical_quantity' => $quantity,
            'difference_quantity' => 0,
            'status_barang' => 'Sesuai',
        ];
    }
}
