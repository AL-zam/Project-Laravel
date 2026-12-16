<?php

namespace Tests\Feature\Client;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_client_dapat_melihat_dan_memperbarui_profil_serta_kata_sandi(): void
    {
        $this->withoutVite();

        $client = new Client;
        $client->forceFill([
            'code' => 'CL-AKUN',
            'name' => 'PT Maju Bersama',
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Budi Santoso',
            'email' => 'budi@majubersama.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $this->actingAs($user)
            ->get(route('client.account.edit'))
            ->assertOk()
            ->assertSee('Budi Santoso');

        $this->actingAs($user)
            ->put(route('client.account.update'), [
                'name' => 'Budi Santoso Baru',
                'email' => 'budi.baru@majubersama.id',
                'current_password' => 'rahasia123',
                'password' => 'sandibaru123',
                'password_confirmation' => 'sandibaru123',
            ])
            ->assertRedirect(route('client.account.edit'));

        $user->refresh();
        $this->assertSame('Budi Santoso Baru', $user->name);
        $this->assertSame('budi.baru@majubersama.id', $user->email);
        $this->assertTrue(Hash::check('sandibaru123', $user->password));
    }
}
