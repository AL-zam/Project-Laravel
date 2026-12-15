<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'unit_id' => Unit::factory(),
            'code' => fake()->unique()->bothify('BRG-#####'),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'min_stock' => 5,
            'status' => 'Aktif',
        ];
    }
}
