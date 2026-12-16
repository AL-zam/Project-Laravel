<?php

namespace Tests\Unit\Services;

use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Inventory\StockTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockTransferServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_menjaga_total_stok_client_tetap_seimbang(): void
    {
        $client = new Client;
        $client->forceFill([
            'code' => 'CL-TRF',
            'name' => 'PT Transfer',
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Dina Marlina',
            'email' => 'dina@transfer.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $category = new Category;
        $category->forceFill(['client_id' => $client->id, 'name' => 'ATK', 'status' => 'Aktif'])->save();

        $brand = new Brand;
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Karya', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Box', 'symbol' => 'Box', 'status' => 'Aktif'])->save();

        $item = new Item;
        $item->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'ATK-01',
            'name' => 'Spidol Papan',
            'min_stock' => 2,
            'status' => 'Aktif',
        ])->save();

        $gudangA = new Warehouse;
        $gudangA->forceFill(['client_id' => $client->id, 'code' => 'GDG-A', 'name' => 'Gudang A', 'status' => 'Aktif'])->save();

        $gudangB = new Warehouse;
        $gudangB->forceFill(['client_id' => $client->id, 'code' => 'GDG-B', 'name' => 'Gudang B', 'status' => 'Aktif'])->save();

        $balanceA = new StockBalance;
        $balanceA->forceFill(['client_id' => $client->id, 'item_id' => $item->id, 'warehouse_id' => $gudangA->id, 'quantity' => 50])->save();

        $this->actingAs($user);

        app(StockTransferService::class)->transfer($user, [
            'item_id' => $item->id,
            'from_warehouse_id' => $gudangA->id,
            'to_warehouse_id' => $gudangB->id,
            'quantity' => 17.5,
        ]);

        $totalClient = StockBalance::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('item_id', $item->id)
            ->sum('quantity');

        $this->assertEquals(50.0, (float) $totalClient);

        $gudangB->forceFill(['status' => 'Nonaktif'])->save();

        $this->expectException(ValidationException::class);

        app(StockTransferService::class)->transfer($user, [
            'item_id' => $item->id,
            'from_warehouse_id' => $gudangA->id,
            'to_warehouse_id' => $gudangB->id,
            'quantity' => 5,
        ]);
    }
}