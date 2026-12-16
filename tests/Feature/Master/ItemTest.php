<?php

namespace Tests\Feature\Master;

use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Item;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_client_dapat_crud_dan_nonaktifkan_barang(): void
    {
        $this->withoutVite();

        [, $userA, $catA, $brandA, $unitA] = $this->createClientWithMasters('CL-A', 'budi@majujaya.id');

        $this->actingAs($userA)
            ->post(route('client.master.items.store'), [
                'code' => 'brg-001',
                'name' => 'Mouse Wireless',
                'category_id' => $catA->id,
                'brand_id' => $brandA->id,
                'unit_id' => $unitA->id,
                'min_stock' => 10,
                'description' => 'Mouse kantor',
            ])
            ->assertRedirect(route('client.master.items.index'));

        $item = Item::withoutGlobalScopes()->where('code', 'BRG-001')->first();
        $this->assertNotNull($item);
        $this->assertSame($userA->client_id, $item->client_id);
        $this->assertSame('Aktif', $item->status);

        $this->actingAs($userA)
            ->get(route('client.master.items.show', $item))
            ->assertOk()
            ->assertSee('Mouse Wireless');

        $this->actingAs($userA)
            ->put(route('client.master.items.update', $item), [
                'code' => 'BRG-001',
                'name' => 'Mouse Wireless Pro',
                'category_id' => $catA->id,
                'brand_id' => $brandA->id,
                'unit_id' => $unitA->id,
                'min_stock' => 15,
            ])
            ->assertRedirect(route('client.master.items.index'));

        $this->assertSame('Mouse Wireless Pro', $item->fresh()->name);

        $this->actingAs($userA)
            ->patch(route('client.master.items.status', $item))
            ->assertRedirect();

        $this->assertSame('Nonaktif', $item->fresh()->status);
    }

    public function test_kode_unik_per_client_dan_menolak_master_milik_client_lain_atau_min_stock_negatif(): void
    {
        [, $userA, $catA, $brandA, $unitA] = $this->createClientWithMasters('CL-A', 'budi@majujaya.id');
        [$clientB, $userB, $catB, $brandB, $unitB] = $this->createClientWithMasters('CL-B', 'siti@sinar.id');

        $this->actingAs($userA)
            ->post(route('client.master.items.store'), [
                'code' => 'BRG-100',
                'name' => 'Keyboard',
                'category_id' => $catA->id,
                'brand_id' => $brandA->id,
                'unit_id' => $unitA->id,
                'min_stock' => 5,
            ])
            ->assertRedirect(route('client.master.items.index'));

        // Kode duplikat di client yang sama ditolak.
        $this->actingAs($userA)
            ->post(route('client.master.items.store'), [
                'code' => 'BRG-100',
                'name' => 'Keyboard Lain',
                'category_id' => $catA->id,
                'brand_id' => $brandA->id,
                'unit_id' => $unitA->id,
                'min_stock' => 5,
            ])
            ->assertSessionHasErrors('code');

        // Master data milik client lain dan min_stock negatif ditolak.
        $this->actingAs($userA)
            ->post(route('client.master.items.store'), [
                'code' => 'BRG-200',
                'name' => 'Monitor',
                'category_id' => $catB->id,
                'brand_id' => $brandB->id,
                'unit_id' => $unitB->id,
                'min_stock' => -1,
            ])
            ->assertSessionHasErrors(['category_id', 'brand_id', 'unit_id', 'min_stock']);

        // Kode barang sama pada client berbeda diperbolehkan.
        $this->actingAs($userB)
            ->post(route('client.master.items.store'), [
                'code' => 'BRG-100',
                'name' => 'Keyboard Client B',
                'category_id' => $catB->id,
                'brand_id' => $brandB->id,
                'unit_id' => $unitB->id,
                'min_stock' => 2,
            ])
            ->assertRedirect(route('client.master.items.index'));

        $itemB = Item::withoutGlobalScopes()->where('client_id', $clientB->id)->first();

        $this->actingAs($userA)
            ->get(route('client.master.items.show', $itemB))
            ->assertNotFound();
    }

    private function createClientWithMasters(string $code, string $email): array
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

        $category = new Category;
        $category->forceFill(['client_id' => $client->id, 'name' => 'Elektronik', 'status' => 'Aktif'])->save();

        $brand = new Brand;
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Logitech', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Unit', 'symbol' => 'unit', 'status' => 'Aktif'])->save();

        return [$client, $user, $category, $brand, $unit];
    }
}
