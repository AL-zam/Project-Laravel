<?php

namespace Tests\Feature\Master;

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

class ItemSearchFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_pencarian_dan_filter_barang_hanya_menampilkan_data_client_aktif(): void
    {
        $this->withoutVite();

        [$clientA, $userA, $catA, $brandA, $unitA, $whA] = $this->seedClient('CL-A', 'budi@majujaya.id');
        [$clientB, , $catB, $brandB, $unitB] = $this->seedClient('CL-B', 'siti@sinar.id');

        $itemNormal = new Item;
        $itemNormal->forceFill([
            'client_id' => $clientA->id,
            'category_id' => $catA->id,
            'brand_id' => $brandA->id,
            'unit_id' => $unitA->id,
            'code' => 'BRG-NORM',
            'name' => 'Laptop Kerja',
            'min_stock' => 5,
            'status' => 'Aktif',
        ])->save();

        $itemMenipis = new Item;
        $itemMenipis->forceFill([
            'client_id' => $clientA->id,
            'category_id' => $catA->id,
            'brand_id' => $brandA->id,
            'unit_id' => $unitA->id,
            'code' => 'BRG-LOW',
            'name' => 'Tinta Printer',
            'min_stock' => 10,
            'status' => 'Aktif',
        ])->save();

        $itemClientB = new Item;
        $itemClientB->forceFill([
            'client_id' => $clientB->id,
            'category_id' => $catB->id,
            'brand_id' => $brandB->id,
            'unit_id' => $unitB->id,
            'code' => 'BRG-B',
            'name' => 'Laptop Rahasia Client B',
            'min_stock' => 5,
            'status' => 'Aktif',
        ])->save();

        $balNormal = new StockBalance;
        $balNormal->forceFill([
            'client_id' => $clientA->id,
            'item_id' => $itemNormal->id,
            'warehouse_id' => $whA->id,
            'quantity' => 20,
        ])->save();

        $balMenipis = new StockBalance;
        $balMenipis->forceFill([
            'client_id' => $clientA->id,
            'item_id' => $itemMenipis->id,
            'warehouse_id' => $whA->id,
            'quantity' => 4,
        ])->save();

        // Pencarian berdasarkan nama tidak boleh menampilkan barang Client B.
        $this->actingAs($userA)
            ->get(route('client.master.items.index', ['search' => 'Laptop']))
            ->assertOk()
            ->assertSee('Laptop Kerja')
            ->assertDontSee('Tinta Printer')
            ->assertDontSee('Laptop Rahasia Client B');

        // Filter kondisi stok menipis.
        $this->actingAs($userA)
            ->get(route('client.master.items.index', ['stock_condition' => 'menipis']))
            ->assertOk()
            ->assertSee('Tinta Printer')
            ->assertDontSee('Laptop Kerja');

        // Filter gudang.
        $this->actingAs($userA)
            ->get(route('client.master.items.index', ['warehouse_id' => $whA->id]))
            ->assertOk()
            ->assertSee('Laptop Kerja')
            ->assertSee('Tinta Printer');

        // Empty state jika tidak ada hasil.
        $this->actingAs($userA)
            ->get(route('client.master.items.index', ['search' => 'TIDAK-ADA-999']))
            ->assertOk()
            ->assertSee('Belum ada data barang');
    }

    private function seedClient(string $code, string $email): array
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

        $cat = new Category;
        $cat->forceFill(['client_id' => $client->id, 'name' => 'Elektronik', 'status' => 'Aktif'])->save();

        $brand = new Brand;
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Asus', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Unit', 'symbol' => 'unit', 'status' => 'Aktif'])->save();

        $wh = new Warehouse;
        $wh->forceFill(['client_id' => $client->id, 'code' => 'GDG-01', 'name' => 'Gudang Pusat', 'status' => 'Aktif'])->save();

        return [$client, $user, $cat, $brand, $unit, $wh];
    }
}
