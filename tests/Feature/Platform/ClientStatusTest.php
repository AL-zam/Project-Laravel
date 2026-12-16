<?php

namespace Tests\Feature\Platform;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_platform_dapat_menonaktifkan_client_mencatat_audit_log_dan_memblokir_akses_client(): void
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

        $client = new Client;
        $client->forceFill([
            'code' => 'CL-UTAMA',
            'name' => 'PT Nusantara Jaya',
            'contact' => '081234567890',
            'address' => 'Jl. Sudirman No. 20',
            'status' => 'Aktif',
        ])->save();

        $clientUser = new User;
        $clientUser->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Siti Rahma',
            'email' => 'siti@nusantara.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $this->actingAs($admin)
            ->patch(route('platform.clients.status', $client), ['status' => 'Nonaktif'])
            ->assertRedirect();

        $this->assertSame('Nonaktif', $client->fresh()->status);

        $log = AuditLog::withoutGlobalScopes()->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame($client->id, $log->client_id);
        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame('UPDATE_CLIENT_STATUS', $log->action);
        $this->assertSame(['status' => 'Aktif'], $log->old_value);
        $this->assertSame(['status' => 'Nonaktif'], $log->new_value);

        // Akun milik client nonaktif tidak dapat membuka area client lagi.
        $this->actingAs($clientUser)
            ->get(route('client.dashboard'))
            ->assertRedirect(route('public.login'));

        $this->assertGuest();
    }

    public function test_admin_client_ditolak_mengubah_status_client(): void
    {
        $client = new Client;
        $client->forceFill([
            'code' => 'CL-B',
            'name' => 'CV Jaya Makmur',
            'contact' => '081299990000',
            'address' => 'Jl. Ahmad Yani No. 5',
            'status' => 'Aktif',
        ])->save();

        $clientUser = new User;
        $clientUser->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Andi Pratama',
            'email' => 'andi@jaya.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $this->actingAs($clientUser)
            ->patch(route('platform.clients.status', $client), ['status' => 'Nonaktif'])
            ->assertForbidden();

        $this->assertSame('Aktif', $client->fresh()->status);
    }
}
