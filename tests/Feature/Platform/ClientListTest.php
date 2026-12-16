<?php

namespace Tests\Feature\Platform;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientListTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_platform_dapat_melihat_dashboard_dan_daftar_client_serta_mencari(): void
    {
        $this->withoutVite();

        $admin = $this->createPlatformAdmin();
        $clientA = $this->createClient('CL-MAJU', 'PT Maju Bersama', 'Aktif');
        $clientB = $this->createClient('CL-SINAR', 'CV Sinar Harapan', 'Nonaktif');

        $this->actingAs($admin)
            ->get(route('platform.dashboard'))
            ->assertOk()
            ->assertViewHas('stats', [
                'total' => 2,
                'aktif' => 1,
                'nonaktif' => 1,
            ]);

        $this->actingAs($admin)
            ->get(route('platform.clients.index'))
            ->assertOk()
            ->assertSee($clientA->name)
            ->assertSee($clientB->name);

        $this->actingAs($admin)
            ->get(route('platform.clients.index', ['search' => 'CL-MAJU']))
            ->assertOk()
            ->assertSee($clientA->name)
            ->assertDontSee($clientB->name);

        $this->actingAs($admin)
            ->get(route('platform.clients.show', $clientA))
            ->assertOk()
            ->assertSee($clientA->code);
    }

    public function test_admin_client_ditolak_membuka_daftar_client_platform(): void
    {
        $client = $this->createClient('CL-A', 'PT Karya Abadi', 'Aktif');
        $clientUser = new User;
        $clientUser->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Budi Santoso',
            'email' => 'budi@karya.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $this->actingAs($clientUser)
            ->get(route('platform.clients.index'))
            ->assertForbidden();
    }

    private function createPlatformAdmin(): User
    {
        $admin = new User;
        $admin->forceFill([
            'client_id' => null,
            'role' => UserRole::PLATFORM_ADMIN->value,
            'name' => 'Pengelola Platform',
            'email' => 'platform@sipib.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        return $admin;
    }

    private function createClient(string $code, string $name, string $status): Client
    {
        $client = new Client;
        $client->forceFill([
            'code' => $code,
            'name' => $name,
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => $status,
        ])->save();

        return $client;
    }
}
