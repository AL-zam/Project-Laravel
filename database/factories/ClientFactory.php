<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('CL-####'),
            'name' => fake()->company(),
            'address' => fake()->address(),
            'contact' => fake()->phoneNumber(),
            'status' => 'Aktif',
        ];
    }
}
