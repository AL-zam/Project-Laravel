<?php

namespace Tests\Feature\Inventory;

use App\Enums\StockTransactionType;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\StockTransaction;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpeningStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_dapat_mencatat_stok_awal_dan_menolak_duplikasi_stok_awal(): void
    {
        $this->withoutVite();

        [$client, $user, $item, $warehouse] = $this->seedClientData('CL-A', 'budi@majujaya.id');

        $this->actingAs($user)
            ->post(route('client.inventory.opening.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 25,
                'note' => 'Saldo pembukaan gudang utama',
            ])
            ->assertRedirect(route('client.inventory.opening.index'))
            ->assertSessionHas('success');

        $balance = StockBalance::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('25.00', (string) $balance->quantity);

        $this->assertDatabaseHas('tb_stock_transactions', [
            'client_id' => $client->id,
            'item_id' => $item->id,
            'warehouse_id' => $warehouse->id,
            'type' => StockTransactionType::OPENING->value,
        ]);

        // Pencatatan stok awal kedua pada pasangan barang-gudang yang sama harus ditolak.
        $this->actingAs($user)
            ->post(route('client.inventory.opening.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 10,
            ])
            ->assertSessionHasErrors('item_id');

        $this->assertSame(1, StockTransaction::withoutGlobalScopes()->where('client_id', $client->id)->count());
    }

    public function test_menolak_stok_awal_negatif_dan_lintas_client(): void
    {
        [, $userA, $itemA, $warehouseA] = $this->seedClientData('CL-A', 'budi@majujaya.id');
        [, , $itemB, $warehouseB] = $this->seedClientData('CL-B', 'siti@sinar.id');

        $this->actingAs($userA)
            ->post(route('client.inventory.opening.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $itemA->id,
                'warehouse_id' => $warehouseA->id,
                'quantity' => -5,
            ])
            ->assertSessionHasErrors('quantity');

        $this->actingAs($userA)
            ->post(route('client.inventory.opening.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $itemB->id,
                'warehouse_id' => $warehouseB->id,
                'quantity' => 10,
            ])
            ->assertSessionHasErrors(['item_id', 'warehouse_id']);
    }

    private function seedClientData(string $code, string $email): array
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
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Garuda', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Unit', 'symbol' => 'Unit', 'status' => 'Aktif'])->save();

        $item = new Item;
        $item->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'BRG-'.$code,
            'name' => 'Monitor '.$code,
            'min_stock' => 3,
            'status' => 'Aktif',
        ])->save();

        $warehouse = new Warehouse;
        $warehouse->forceFill([
            'client_id' => $client->id,
            'code' => 'GDG-'.$code,
            'name' => 'Gudang '.$code,
            'status' => 'Aktif',
        ])->save();

        return [$client, $user, $item, $warehouse];
    }
}