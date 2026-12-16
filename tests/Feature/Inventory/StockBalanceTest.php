<?php

namespace Tests\Feature\Inventory;

use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_melihat_saldo_stok_per_gudang_dan_terisolasi_antar_client(): void
    {
        $this->withoutVite();

        [$clientA, $userA, $itemA, $gudangA1, $gudangA2] = $this->seedClientInventory('CL-A', 'andi@majujaya.id');
        [$clientB, , $itemB, $gudangB1] = $this->seedClientInventory('CL-B', 'rina@nusantara.id');

        $this->createBalance($clientA->id, $itemA->id, $gudangA1->id, 15);
        $this->createBalance($clientA->id, $itemA->id, $gudangA2->id, 5);
        $this->createBalance($clientB->id, $itemB->id, $gudangB1->id, 99);

        $this->actingAs($userA)
            ->get(route('client.inventory.balances.index', ['warehouse_id' => $gudangA1->id]))
            ->assertOk()
            ->assertSee($itemA->code)
            ->assertSee('15,00')
            ->assertDontSee($itemB->code)
            ->assertDontSee('99,00');

        $this->actingAs($userA)
            ->get(route('client.inventory.balances.warehouse', $gudangA1))
            ->assertOk()
            ->assertSee($gudangA1->name)
            ->assertSee($itemA->name);

        $this->actingAs($userA)
            ->get(route('client.inventory.balances.warehouse', $gudangB1))
            ->assertNotFound();

        $this->actingAs($userA)
            ->get(route('client.inventory.balances.item', $itemA))
            ->assertOk()
            ->assertSee('20,00');
    }

    private function createBalance(int $clientId, int $itemId, int $warehouseId, float $qty): void
    {
        $balance = new StockBalance;
        $balance->forceFill([
            'client_id' => $clientId,
            'item_id' => $itemId,
            'warehouse_id' => $warehouseId,
            'quantity' => $qty,
        ])->save();
    }

    private function seedClientInventory(string $code, string $email): array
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
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Nusantara', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Unit', 'symbol' => 'Unit', 'status' => 'Aktif'])->save();

        $item = new Item;
        $item->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'BRG-'.$code,
            'name' => 'Laptop '.$code,
            'min_stock' => 5,
            'status' => 'Aktif',
        ])->save();

        $gudang1 = new Warehouse;
        $gudang1->forceFill([
            'client_id' => $client->id,
            'code' => 'GDG-1',
            'name' => 'Gudang Utama '.$code,
            'status' => 'Aktif',
        ])->save();

        $gudang2 = new Warehouse;
        $gudang2->forceFill([
            'client_id' => $client->id,
            'code' => 'GDG-2',
            'name' => 'Gudang Cabang '.$code,
            'status' => 'Aktif',
        ])->save();

        return [$client, $user, $item, $gudang1, $gudang2];
    }
}