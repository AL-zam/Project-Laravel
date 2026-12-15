<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action' => 'CREATE',
            'entity_type' => 'Item',
            'entity_id' => fake()->numberBetween(1, 100),
            'description' => 'Data dibuat untuk pengujian.',
            'old_value' => null,
            'new_value' => ['name' => fake()->words(2, true)],
            'ip_address' => '127.0.0.1',
        ];
    }
}
