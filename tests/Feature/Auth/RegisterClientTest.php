<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use App\Services\Auth\ClientRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use RuntimeException;
use Tests\TestCase;

class RegisterClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_calon_pengguna_dapat_mendaftar_client_dan_langsung_login(): void
    {
        $response = $this->post(route('public.register.submit'), [
            'client_name' => 'CV Maju Bersama',
            'contact' => '081234567890',
            'address' => '',
            'admin_name' => 'Budi Santoso',
            'email' => 'Budi@Mail.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            // Field liar harus diabaikan oleh validasi dan service.
            'role' => UserRole::PLATFORM_ADMIN->value,
            'client_id' => 999,
        ]);

        $response->assertRedirect(route('client.dashboard'));
        $this->assertAuthenticated();

        $client = Client::query()->where('name', 'CV Maju Bersama')->first();
        $this->assertNotNull($client);
        $this->assertSame('Aktif', $client->status);
        $this->assertSame('', $client->address);

        $user = User::query()->where('email', 'budi@mail.id')->first();
        $this->assertNotNull($user);
        $this->assertSame($client->id, $user->client_id);
        $this->assertSame(UserRole::ADMIN_CLIENT->value, $user->role);
        $this->assertSame('Aktif', $user->status);
    }

    public function test_registrasi_menolak_email_yang_sudah_terdaftar(): void
    {
        $client = new Client;
        $client->forceFill([
            'code' => 'CL-ADA-01',
            'name' => 'PT Nusantara',
            'contact' => '081200001111',
            'address' => 'Jl. Merdeka No. 10',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Siti Rahma',
            'email' => 'siti@nusantara.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $response = $this->from(route('public.register'))->post(route('public.register.submit'), [
            'client_name' => 'CV Baru',
            'contact' => '081299998888',
            'admin_name' => 'Andi Pratama',
            'email' => 'siti@nusantara.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('public.register'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('tb_clients', 1);
    }

    public function test_registrasi_bersifat_atomik_dan_rollback_jika_insert_user_gagal(): void
    {
        Event::listen('eloquent.creating: '.User::class, function (): void {
            throw new RuntimeException('Simulasi gagal membuat user');
        });

        try {
            app(ClientRegistrationService::class)->register([
                'client_name' => 'PT Gagal Atomik',
                'contact' => '081277776666',
                'address' => 'Jl. Sudirman No. 5',
                'admin_name' => 'Rina Kartika',
                'email' => 'rina@gagal.id',
                'password' => 'rahasia123',
            ]);

            $this->fail('Seharusnya transaksi melempar exception.');
        } catch (RuntimeException) {
            // Diharapkan gagal untuk menguji rollback.
        }

        $this->assertDatabaseCount('tb_clients', 0);
        $this->assertDatabaseCount('tb_users', 0);
    }
}
