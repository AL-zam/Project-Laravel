<?php

namespace Tests\Unit\Services;

use App\Enums\StockTransactionType;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Inventory\StockMovementService;
use App\Support\ClientContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockMovementServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_mutasi_masuk_dan_keluar_memperbarui_saldo_dan_menolak_stok_negatif(): void
    {
        [$client, $user, $item, $warehouse] = $this->seedEnvironment();
        app(ClientContext::class)->setClient($client);

        $service = app(StockMovementService::class);

        $txIn = $service->record($user, StockTransactionType::IN, $item->id, $warehouse->id, 10.50, [
            'source' => 'Supplier Jaya',
            'purpose' => 'Restok gudang',
        ]);

        $this->assertSame('10.50', (string) $txIn->balance_after);

        $txOut = $service->record($user, StockTransactionType::OUT, $item->id, $warehouse->id, 4.25, [
            'destination' => 'Divisi Operasional',
            'purpose' => 'Pemakaian rutin',
        ]);

        $this->assertSame('6.25', (string) $txOut->balance_after);

        $balance = StockBalance::withoutGlobalScopes()
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('6.25', (string) $balance->quantity);

        $this->expectException(ValidationException::class);

        $service->record($user, StockTransactionType::OUT, $item->id, $warehouse->id, 7.00, [
            'destination' => 'Divisi IT',
            'purpose' => 'Melebihi saldo',
        ]);
    }

    public function test_menolak_barang_atau_gudang_nonaktif(): void
    {
        [$client, $user, $item, $warehouse] = $this->seedEnvironment();
        app(ClientContext::class)->setClient($client);

        $item->forceFill(['status' => 'Nonaktif'])->save();

        $this->expectException(ValidationException::class);

        app(StockMovementService::class)->record(
            $user,
            StockTransactionType::IN,
            $item->id,
            $warehouse->id,
            5,
            ['source' => 'Supplier', 'purpose' => 'Tes'],
        );
    }

    private function seedEnvironment(): array
    {
       $client = new Client;
        $client->forceFill([
            'code' => 'CL-UNIT',
            'name' => 'PT Unit',
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Budi Santoso',
            'email' => 'budi@unit.id',
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        $category = new Category;
        $category->forceFill(['client_id' => $client->id, 'name' => 'Umum', 'status' => 'Aktif'])->save();

        $brand = new Brand;
        $brand->forceFill(['client_id' => $client->id, 'name' => 'Lokal', 'status' => 'Aktif'])->save();

        $unit = new Unit;
        $unit->forceFill(['client_id' => $client->id, 'name' => 'Pcs', 'symbol' => 'Pcs', 'status' => 'Aktif'])->save();

        $item = new Item;
        $item->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'BRG-01',
            'name' => 'Kertas A4',
            'min_stock' => 2,
            'status' => 'Aktif',
        ])->save();

        $warehouse = new Warehouse;
        $warehouse->forceFill([
            'client_id' => $client->id,
            'code' => 'GDG-01',
            'name' => 'Gudang Utama',
            'status' => 'Aktif',
        ])->save();

        return [$client, $user, $item, $warehouse];
    }
}