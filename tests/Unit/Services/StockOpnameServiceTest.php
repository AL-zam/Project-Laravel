<?php

namespace Tests\Unit\Services;

use App\Enums\OpnameItemStatus;
use App\Enums\StockOpnameStatus;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Inventory\StockOpnameService;
use App\Support\ClientContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockOpnameServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_selisih_lebih_menambah_saldo_saat_konfirmasi(): void
    {
        $client = new Client;
        $client->forceFill([
            'code' => 'CL-OPN',
            'name' => 'PT Opname',
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Hendra Wijaya',
            'email' => 'hendra@opname.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $category = new Category;
        $category->forceFill(['client_id' => $client->id, 'name' => 'ATK', 'status' => 'Aktif'])->save();

        $brand = new Brand;
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Lokal', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Rim', 'symbol' => 'Rim', 'status' => 'Aktif'])->save();

        $item = new Item;
        $item->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'ATK-09',
            'name' => 'Kertas F4',
            'min_stock' => 2,
            'status' => 'Aktif',
        ])->save();

        $warehouse = new Warehouse;
        $warehouse->forceFill(['client_id' => $client->id, 'code' => 'GDG-01', 'name' => 'Gudang Utama', 'status' => 'Aktif'])->save();

        $balance = new StockBalance;
        $balance->forceFill(['client_id' => $client->id, 'item_id' => $item->id, 'warehouse_id' => $warehouse->id, 'quantity' => 12])->save();

        app(ClientContext::class)->setUser($user);

        $service = app(StockOpnameService::class);
        $opname = $service->createDraft($user, [
            'warehouse_id' => $warehouse->id,
            'opname_date' => now()->toDateString(),
        ]);

        $detail = $opname->details()->firstOrFail();
        $service->updateDetails($user, $opname, [$detail->id => 15.5]);

        $detail->refresh();
        $this->assertSame('3.50', (string) $detail->difference_quantity);
        $this->assertSame(OpnameItemStatus::LEBIH->value, $detail->status_barang);

        $confirmed = $service->confirm($user, $opname);
        $this->assertSame(StockOpnameStatus::CONFIRMED->value, $confirmed->status);
        $this->assertSame('15.50', (string) $balance->fresh()->quantity);
    }
}