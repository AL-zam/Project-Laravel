<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_mengakhiri_sesi_dan_route_terproteksi_tidak_dapat_diakses(): void
    {
        $client = new Client;
        $client->forceFill([
            'code' => 'CL-LOGOUT',
            'name' => 'CV Karya Mandiri',
            'contact' => '081234567890',
            'address' => 'Jl. Diponegoro No. 12',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Dewi Lestari',
            'email' => 'dewi@karya.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $this->actingAs($user);

        $response = $this->post(route('public.logout'));

        $response->assertRedirect(route('public.login'));
        $this->assertGuest();

        $this->get(route('client.dashboard'))
            ->assertRedirect(route('public.login'));
    }
}
