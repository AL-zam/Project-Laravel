<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login_saat_membuka_route_terproteksi(): void
    {
        $this->get(route('client.dashboard'))->assertRedirect(route('public.login'));
        $this->get(route('platform.dashboard'))->assertRedirect(route('public.login'));
    }

    public function test_admin_client_ditolak_mengakses_route_platform(): void
    {
        $client = new Client;
        $client->forceFill([
            'code' => 'CL-AUTH-1',
            'name' => 'CV Sinar Pagi',
            'contact' => '081234567890',
            'address' => 'Jl. Ahmad Yani No. 8',
            'status' => 'Aktif',
        ])->save();

        $clientUser = new User;
        $clientUser->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Agus Salim',
            'email' => 'agus@sinarpagi.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $this->actingAs($clientUser)
            ->get(route('platform.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_platform_ditolak_mengakses_route_client(): void
    {
        $platformAdmin = new User;
        $platformAdmin->forceFill([
            'client_id' => null,
            'role' => UserRole::PLATFORM_ADMIN->value,
            'name' => 'Admin Utama',
            'email' => 'admin.utama@sipib.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $this->actingAs($platformAdmin)
            ->get(route('client.dashboard'))
            ->assertForbidden();
    }
}
