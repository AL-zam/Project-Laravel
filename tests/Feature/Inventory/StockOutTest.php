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

class StockOutTest extends TestCase
{
    use RefreshDatabase;

    public function test_barang_keluar_mengurangi_saldo_dan_menyimpan_tujuan_serta_keperluan(): void
    {
        $this->withoutVite();

        [$client, $user, $item, $warehouse] = $this->seedClientDataWithStock('CL-A', 'budi@majujaya.id', 12);

        $response = $this->actingAs($user)
            ->post(route('client.inventory.stock-out.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 5,
                'destination' => 'Divisi Operasional',
                'purpose' => 'Pemakaian rutin',
                'note' => 'Diambil oleh Agus',
            ]);

        $transaction = StockTransaction::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('type', StockTransactionType::OUT->value)
            ->firstOrFail();

        $response->assertRedirect(route('client.inventory.stock-out.show', $transaction));

        $this->assertSame('Divisi Operasional', $transaction->destination);
        $this->assertSame('Pemakaian rutin', $transaction->purpose);
        $this->assertSame('7.00', (string) $transaction->balance_after);

        $balance = StockBalance::withoutGlobalScopes()
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('7.00', (string) $balance->quantity);
    }

    public function test_barang_keluar_melebihi_stok_ditolak_dan_saldo_tetap(): void
    {
        [$client, $user, $item, $warehouse] = $this->seedClientDataWithStock('CL-A', 'budi@majujaya.id', 5);

        $this->actingAs($user)
            ->post(route('client.inventory.stock-out.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 8,
                'destination' => 'Divisi IT',
                'purpose' => 'Penggantian perangkat',
            ])
            ->assertSessionHasErrors('quantity');

        $balance = StockBalance::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('5.00', (string) $balance->quantity);
    }

    private function seedClientDataWithStock(string $code, string $email, float $initialStock): array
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
            'name' => 'Printer '.$code,
            'min_stock' => 2,
            'status' => 'Aktif',
        ])->save();

        $warehouse = new Warehouse;
        $warehouse->forceFill([
            'client_id' => $client->id,
            'code' => 'GDG-'.$code,
            'name' => 'Gudang '.$code,
            'status' => 'Aktif',
        ])->save();

        $balance = new StockBalance;
        $balance->forceFill([
            'client_id' => $client->id,
            'item_id' => $item->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => $initialStock,
        ])->save();

        return [$client, $user, $item, $warehouse];
    }
}