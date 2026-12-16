<?php

namespace Tests\Feature\Master;

use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_client_dapat_crud_dan_nonaktifkan_merek(): void
    {
        $this->withoutVite();

        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');

        $this->actingAs($userA)
            ->post(route('client.master.brands.store'), [
                'name' => 'Logitech',
                'description' => 'Perangkat input komputer',
            ])
            ->assertRedirect(route('client.master.brands.index'));

        $brand = Brand::withoutGlobalScopes()->where('name', 'Logitech')->first();
        $this->assertNotNull($brand);
        $this->assertSame($userA->client_id, $brand->client_id);

        $this->actingAs($userA)
            ->get(route('client.master.brands.index'))
            ->assertOk()
            ->assertSee('Logitech');

        $this->actingAs($userA)
            ->put(route('client.master.brands.update', $brand), [
                'name' => 'Logitech Indonesia',
                'description' => 'Diperbarui',
            ])
            ->assertRedirect(route('client.master.brands.index'));

        $this->assertSame('Logitech Indonesia', $brand->fresh()->name);

        $this->actingAs($userA)
            ->patch(route('client.master.brands.status', $brand))
            ->assertRedirect();

        $this->assertSame('Nonaktif', $brand->fresh()->status);
    }

    public function test_nama_merek_unik_per_client_dan_terisolasi_antar_client(): void
    {
        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');
        [$clientB, $userB] = $this->createClientWithAdmin('CL-B', 'siti@sinar.id');

        $this->actingAs($userA)
            ->post(route('client.master.brands.store'), ['name' => 'Canon'])
            ->assertRedirect(route('client.master.brands.index'));

        $this->actingAs($userA)
            ->post(route('client.master.brands.store'), ['name' => 'Canon'])
            ->assertSessionHasErrors('name');

        $this->actingAs($userB)
            ->post(route('client.master.brands.store'), ['name' => 'Canon'])
            ->assertRedirect(route('client.master.brands.index'));

        $brandB = Brand::withoutGlobalScopes()->where('client_id', $clientB->id)->first();

        $this->actingAs($userA)
            ->get(route('client.master.brands.edit', $brandB))
            ->assertNotFound();
    }

    private function createClientWithAdmin(string $code, string $email): array
    {
        $client = new Client;
        $client->forceFill([
            'code' => $code,
            'name' => 'PT '.$code,
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Admin '.$code,
            'email' => $email,
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        return [$client, $user];
    }
}
