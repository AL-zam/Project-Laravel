<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_client_aktif_dapat_login_dan_diarahkan_ke_dashboard_client(): void
    {
        $client = $this->createClient('Aktif');
        $user = $this->createUser($client->id, UserRole::ADMIN_CLIENT->value, 'budi@mail.id', 'Aktif');

        $response = $this->post(route('public.login.submit'), [
            'email' => 'budi@mail.id',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('client.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_platform_aktif_dapat_login_dan_diarahkan_ke_dashboard_platform(): void
    {
        $admin = $this->createUser(null, UserRole::PLATFORM_ADMIN->value, 'admin@sipib.id', 'Aktif');

        $response = $this->post(route('public.login.submit'), [
            'email' => 'admin@sipib.id',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('platform.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_gagal_untuk_password_salah_akun_nonaktif_dan_client_nonaktif_dengan_pesan_seragam(): void
    {
        $activeClient = $this->createClient('Aktif', 'CL-AKTIF');
        $inactiveClient = $this->createClient('Nonaktif', 'CL-NONAKTIF');

        $this->createUser($activeClient->id, UserRole::ADMIN_CLIENT->value, 'aktif@mail.id', 'Aktif');
        $this->createUser($activeClient->id, UserRole::ADMIN_CLIENT->value, 'user.nonaktif@mail.id', 'Nonaktif');
        $this->createUser($inactiveClient->id, UserRole::ADMIN_CLIENT->value, 'client.nonaktif@mail.id', 'Aktif');

        $wrongPassword = $this->post(route('public.login.submit'), [
            'email' => 'aktif@mail.id',
            'password' => 'salah-password',
        ]);
        $wrongPassword->assertSessionHasErrors('email');
        $msgWrongPassword = session('errors')->first('email');

        $inactiveUser = $this->post(route('public.login.submit'), [
            'email' => 'user.nonaktif@mail.id',
            'password' => 'rahasia123',
        ]);
        $inactiveUser->assertSessionHasErrors('email');
        $msgInactiveUser = session('errors')->first('email');

        $inactiveClientLogin = $this->post(route('public.login.submit'), [
            'email' => 'client.nonaktif@mail.id',
            'password' => 'rahasia123',
        ]);
        $inactiveClientLogin->assertSessionHasErrors('email');
        $msgInactiveClient = session('errors')->first('email');

        $this->assertGuest();
        $this->assertSame($msgWrongPassword, $msgInactiveUser);
        $this->assertSame($msgWrongPassword, $msgInactiveClient);
    }

    private function createClient(string $status, string $code = 'CL-001'): Client
    {
        $client = new Client;
        $client->forceFill([
            'code' => $code,
            'name' => 'PT Maju Jaya '.$code,
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => $status,
        ])->save();

        return $client;
    }

    private function createUser(?int $clientId, string $role, string $email, string $status): User
    {
        $user = new User;
        $user->forceFill([
            'client_id' => $clientId,
            'role' => $role,
            'name' => 'Pengguna Uji',
            'email' => $email,
            'password' => 'rahasia123',
            'status' => $status,
        ])->save();

        return $user;
    }
}
