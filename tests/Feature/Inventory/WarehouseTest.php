<?php

namespace Tests\Feature\Inventory;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarehouseTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_client_dapat_crud_dan_nonaktifkan_gudang(): void
    {
        $this->withoutVite();

        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');

        $this->actingAs($userA)
            ->post(route('client.inventory.warehouses.store'), [
                'code' => 'gdg-pusat',
                'name' => 'Gudang Pusat',
                'location' => 'Jl. Merdeka No. 10',
                'description' => 'Gudang utama',
            ])
            ->assertRedirect(route('client.inventory.warehouses.index'));

        $warehouse = Warehouse::withoutGlobalScopes()->where('code', 'GDG-PUSAT')->first();
        $this->assertNotNull($warehouse);
        $this->assertSame($userA->client_id, $warehouse->client_id);
        $this->assertSame('Aktif', $warehouse->status);

        $this->actingAs($userA)
            ->get(route('client.inventory.warehouses.show', $warehouse))
            ->assertOk()
            ->assertSee('Gudang Pusat');

        $this->actingAs($userA)
            ->put(route('client.inventory.warehouses.update', $warehouse), [
                'code' => 'GDG-PUSAT',
                'name' => 'Gudang Utama Banyuwangi',
                'location' => 'Jl. Ahmad Yani No. 5',
                'description' => 'Diperbarui',
            ])
            ->assertRedirect(route('client.inventory.warehouses.index'));

        $this->assertSame('Gudang Utama Banyuwangi', $warehouse->fresh()->name);

        $this->actingAs($userA)
            ->patch(route('client.inventory.warehouses.status', $warehouse))
            ->assertRedirect();

        $this->assertSame('Nonaktif', $warehouse->fresh()->status);
    }

    public function test_kode_gudang_unik_per_client_dan_terisolasi_antar_client(): void
    {
        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');
        [$clientB, $userB] = $this->createClientWithAdmin('CL-B', 'siti@sinar.id');

        $this->actingAs($userA)
            ->post(route('client.inventory.warehouses.store'), [
                'code' => 'GDG-01',
                'name' => 'Gudang A',
            ])
            ->assertRedirect(route('client.inventory.warehouses.index'));

        $this->actingAs($userA)
            ->post(route('client.inventory.warehouses.store'), [
                'code' => 'GDG-01',
                'name' => 'Gudang Duplikat',
            ])
            ->assertSessionHasErrors('code');

        // Kode gudang yang sama pada client berbeda diperbolehkan.
        $this->actingAs($userB)
            ->post(route('client.inventory.warehouses.store'), [
                'code' => 'GDG-01',
                'name' => 'Gudang B',
            ])
            ->assertRedirect(route('client.inventory.warehouses.index'));

        $warehouseB = Warehouse::withoutGlobalScopes()->where('client_id', $clientB->id)->first();

        $this->actingAs($userA)
            ->get(route('client.inventory.warehouses.edit', $warehouseB))
            ->assertNotFound();

        $this->actingAs($userA)
            ->patch(route('client.inventory.warehouses.status', $warehouseB))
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
