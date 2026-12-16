<?php

namespace Tests\Feature\Security;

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
use App\Services\Inventory\StockMovementService;
use App\Support\ClientContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class StockNonNegativeTest extends TestCase
{
    use RefreshDatabase;

    public function test_saldo_selalu_sama_dengan_akumulasi_riwayat_dan_tidak_bisa_diubah(): void
    {
        [$client, $user, $item, $warehouse] = $this->seedEnvironment('CL-INV', 'budi@invarian.id');
        app(ClientContext::class)->setUser($user);

        $service = app(StockMovementService::class);

        $service->record($user, StockTransactionType::OPENING, $item->id, $warehouse->id, 10);
        $service->record($user, StockTransactionType::IN, $item->id, $warehouse->id, 15.5, ['source' => 'Supplier', 'purpose' => 'Restok']);
        $service->record($user, StockTransactionType::OUT, $item->id, $warehouse->id, 4.25, ['destination' => 'Produksi', 'purpose' => 'Pakai']);
        $service->record($user, StockTransactionType::ADJUSTMENT, $item->id, $warehouse->id, -1.25, ['purpose' => 'Koreksi fisik']);

        $transactions = StockTransaction::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->get();

        $computed = 0.0;
        foreach ($transactions as $tx) {
            $type = StockTransactionType::from($tx->type);
            $qty = (float) $tx->quantity;
            $computed += $type->isOutgoing() ? -$qty : $qty;
        }

        $balance = StockBalance::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertEquals(round($computed, 2), round((float) $balance->quantity, 2));
        $this->assertEquals(20.0, round((float) $balance->quantity, 2));

        // Riwayat transaksi bersifat append-only dan wajib menolak update.
        $this->expectException(LogicException::class);
        $first = $transactions->first();
        $first->note = 'Coba ubah histori';
        $first->save();
    }

    public function test_kinerja_simpan_transaksi_stok_di_bawah_2_detik_tc29(): void
    {
        [, $user, $item, $warehouse] = $this->seedEnvironment('CL-PERF', 'rina@performa.id');

        $start = microtime(true);

        $this->actingAs($user)
            ->post(route('client.inventory.stock-in.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 50,
                'source' => 'Supplier Utama',
                'purpose' => 'Uji performa TC-29',
            ])
            ->assertRedirect();

        $elapsedSeconds = microtime(true) - $start;

        $this->assertLessThan(2.0, $elapsedSeconds, 'Penyimpanan transaksi stok melebihi batas NFR-PERF-03 (2 detik).');
    }

    private function seedEnvironment(string $code, string $email): array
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
        $category->forceFill(['client_id' => $client->id, 'name' => 'Umum', 'status' => 'Aktif'])->save();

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

        return [$client, $user, $item, $warehouse];
    }
}