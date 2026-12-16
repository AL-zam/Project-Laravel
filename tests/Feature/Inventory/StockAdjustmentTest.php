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

class StockAdjustmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_adjustment_menyesuaikan_saldo_dengan_alasan_wajib(): void
    {
        $this->withoutVite();

        [$client, $user, $item, $warehouse] = $this->seedClientWithStock('CL-A', 'budi@majujaya.id', 20);

        $this->actingAs($user)
            ->post(route('client.inventory.adjustments.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'actual_quantity' => 17,
                'reason' => '',
            ])
            ->assertSessionHasErrors('reason');

        $this->actingAs($user)
            ->post(route('client.inventory.adjustments.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'actual_quantity' => 17,
                'reason' => 'Barang rusak di rak',
                'note' => 'Verifikasi kepala gudang',
            ])
            ->assertRedirect();

        $balance = StockBalance::withoutGlobalScopes()
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('17.00', (string) $balance->quantity);

        $tx = StockTransaction::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('type', StockTransactionType::ADJUSTMENT->value)
            ->firstOrFail();

        $this->assertSame('-3.00', (string) $tx->quantity);
        $this->assertSame('17.00', (string) $tx->balance_after);
        $this->assertSame('Barang rusak di rak', $tx->purpose);
    }

    private function seedClientWithStock(string $code, string $email, float $initialStock): array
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
            'name' => 'Scanner '.$code,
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