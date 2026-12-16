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

class StockTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_antar_gudang_memperbarui_kedua_saldo_secara_atomik(): void
    {
        $this->withoutVite();

        [$client, $user, $item, $gudangA, $gudangB] = $this->seedClientWithTwoWarehouses('CL-A', 'budi@majujaya.id', 30);

        $this->actingAs($user)
            ->post(route('client.inventory.transfers.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'from_warehouse_id' => $gudangA->id,
                'to_warehouse_id' => $gudangB->id,
                'quantity' => 20,
                'purpose' => 'Distribusi cabang',
            ])
            ->assertRedirect();

        $balanceA = StockBalance::withoutGlobalScopes()
            ->where('item_id', $item->id)
            ->where('warehouse_id', $gudangA->id)
            ->firstOrFail();

        $balanceB = StockBalance::withoutGlobalScopes()
            ->where('item_id', $item->id)
            ->where('warehouse_id', $gudangB->id)
            ->firstOrFail();

        $this->assertSame('10.00', (string) $balanceA->quantity);
        $this->assertSame('20.00', (string) $balanceB->quantity);

        $transactions = StockTransaction::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->get();

        $this->assertCount(2, $transactions);
        $this->assertSame(
            $transactions->firstWhere('type', StockTransactionType::TRANSFER_OUT->value)->reference_code,
            $transactions->firstWhere('type', StockTransactionType::TRANSFER_IN->value)->reference_code,
        );
    }

    public function test_menolak_transfer_ke_gudang_sama_atau_stok_kurang(): void
    {
        [, $user, $item, $gudangA, $gudangB] = $this->seedClientWithTwoWarehouses('CL-A', 'budi@majujaya.id', 10);

        $this->actingAs($user)
            ->post(route('client.inventory.transfers.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'from_warehouse_id' => $gudangA->id,
                'to_warehouse_id' => $gudangA->id,
                'quantity' => 5,
            ])
            ->assertSessionHasErrors('to_warehouse_id');

        $this->actingAs($user)
            ->post(route('client.inventory.transfers.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'from_warehouse_id' => $gudangA->id,
                'to_warehouse_id' => $gudangB->id,
                'quantity' => 15,
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(
            '10.00',
            (string) StockBalance::withoutGlobalScopes()->where('warehouse_id', $gudangA->id)->value('quantity'),
        );
    }

    private function seedClientWithTwoWarehouses(string $code, string $email, float $initialA): array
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
            'name' => 'Router '.$code,
            'min_stock' => 2,
            'status' => 'Aktif',
        ])->save();

        $gudangA = new Warehouse;
        $gudangA->forceFill(['client_id' => $client->id, 'code' => 'GDG-A', 'name' => 'Gudang A', 'status' => 'Aktif'])->save();

        $gudangB = new Warehouse;
        $gudangB->forceFill(['client_id' => $client->id, 'code' => 'GDG-B', 'name' => 'Gudang B', 'status' => 'Aktif'])->save();

        $balance = new StockBalance;
        $balance->forceFill([
            'client_id' => $client->id,
            'item_id' => $item->id,
            'warehouse_id' => $gudangA->id,
            'quantity' => $initialA,
        ])->save();

        return [$client, $user, $item, $gudangA, $gudangB];
    }
}