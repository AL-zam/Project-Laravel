<?php

namespace Tests\Feature\Security;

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

class CrossClientTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_ke_gudang_client_lain_ditolak_dan_saldo_tidak_berubah(): void
    {
        [, $userA, $itemA, $gudangA] = $this->seedClient('CL-A', 'budi@clienta.id', 25);
        [, , , $gudangB] = $this->seedClient('CL-B', 'siti@clientb.id', 10);

        $this->actingAs($userA)
            ->post(route('client.inventory.transfers.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $itemA->id,
                'from_warehouse_id' => $gudangA->id,
                'to_warehouse_id' => $gudangB->id,
                'quantity' => 5,
            ])
            ->assertSessionHasErrors('to_warehouse_id');

        $this->assertSame(
            '25.00',
            (string) StockBalance::withoutGlobalScopes()
                ->where('item_id', $itemA->id)
                ->where('warehouse_id', $gudangA->id)
                ->value('quantity'),
        );
    }

    private function seedClient(string $code, string $email, float $stock): array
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
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Lokal', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Unit', 'symbol' => 'Unit', 'status' => 'Aktif'])->save();

        $item = new Item;
        $item->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'BRG-'.$code,
            'name' => 'Barang '.$code,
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
            'quantity' => $stock,
        ])->save();

        return [$client, $user, $item, $warehouse];
    }
}