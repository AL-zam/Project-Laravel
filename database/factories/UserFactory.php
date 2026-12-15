<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'status' => 'Aktif',
        ];
    }

    public function platformAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'client_id' => null,
            'role' => UserRole::PLATFORM_ADMIN->value,
        ]);
    }

    public function forClient(int $clientId): static
    {
        return $this->state(fn (array $attributes) => [
            'client_id' => $clientId,
            'role' => UserRole::ADMIN_CLIENT->value,
        ]);
    }
}
