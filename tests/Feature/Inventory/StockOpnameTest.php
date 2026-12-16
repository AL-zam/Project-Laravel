<?php

namespace Tests\Feature\Inventory;

use App\Enums\OpnameItemStatus;
use App\Enums\StockOpnameStatus;
use App\Enums\StockTransactionType;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\StockOpname;
use App\Models\StockTransaction;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Support\ClientContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockOpnameTest extends TestCase
{
    use RefreshDatabase;

    public function test_siklus_stock_opname_hitung_selisih_konfirmasi_dan_tolak_konfirmasi_ganda(): void
    {
        $this->withoutVite();

        [$client, $user, $itemA, $itemB, $warehouse] = $this->seedClientWithTwoItems('CL-A', 'budi@majujaya.id');

        $this->actingAs($user)
            ->post(route('client.inventory.opnames.store'), [
                'opname_date' => now()->toDateString(),
                'warehouse_id' => $warehouse->id,
                'note' => 'Opname bulanan',
            ])
            ->assertRedirect();

        app(ClientContext::class)->setUser($user);

        $opname = StockOpname::withoutGlobalScopes()->where('client_id', $client->id)->firstOrFail();
        $opname->load('details');
        $this->assertSame(StockOpnameStatus::DRAFT->value, $opname->status);
        $this->assertCount(2, $opname->details);

        // Konfirmasi saat masih ada barang Belum Dicek harus ditolak.
        $this->actingAs($user)
            ->post(route('client.inventory.opnames.confirm', $opname))
            ->assertSessionHasErrors('opname');

        $detailA = $opname->details->firstWhere('item_id', $itemA->id);
        $detailB = $opname->details->firstWhere('item_id', $itemB->id);

        $this->actingAs($user)
            ->put(route('client.inventory.opnames.details.update', $opname), [
                'physical_quantities' => [
                    $detailA->id => 18, // sistem 20 -> selisih -2 (Kurang)
                    $detailB->id => 10, // sistem 10 -> selisih 0 (Sesuai)
                ],
            ])
            ->assertRedirect(route('client.inventory.opnames.show', $opname));

        $this->assertSame(OpnameItemStatus::KURANG->value, $detailA->fresh()->status_barang);
        $this->assertSame(OpnameItemStatus::SESUAI->value, $detailB->fresh()->status_barang);

        $this->actingAs($user)
            ->post(route('client.inventory.opnames.confirm', $opname))
            ->assertRedirect(route('client.inventory.opnames.show', $opname))
            ->assertSessionHas('success');

        $this->assertSame(StockOpnameStatus::CONFIRMED->value, $opname->fresh()->status);

        $balanceA = StockBalance::withoutGlobalScopes()
            ->where('item_id', $itemA->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('18.00', (string) $balanceA->quantity);

        $adjustments = StockTransaction::withoutGlobalScopes()
            ->where('client_id', $client->id)
            ->where('type', StockTransactionType::ADJUSTMENT->value)
            ->get();

        $this->assertCount(1, $adjustments);
        $this->assertSame('-2.00', (string) $adjustments->first()->quantity);

        // Konfirmasi kedua kali harus ditolak dan tidak membuat adjustment ganda.
        $this->actingAs($user)
            ->post(route('client.inventory.opnames.confirm', $opname))
            ->assertSessionHasErrors('opname');

        $this->assertSame(
            1,
            StockTransaction::withoutGlobalScopes()
                ->where('client_id', $client->id)
                ->where('type', StockTransactionType::ADJUSTMENT->value)
                ->count(),
        );
    }

    public function test_pembatalan_opname_tidak_mengubah_saldo_stok(): void
    {
        [$client, $user, $itemA, , $warehouse] = $this->seedClientWithTwoItems('CL-B', 'siti@sinar.id');

        $this->actingAs($user)
            ->post(route('client.inventory.opnames.store'), [
                'opname_date' => now()->toDateString(),
                'warehouse_id' => $warehouse->id,
            ]);

        $opname = StockOpname::withoutGlobalScopes()->where('client_id', $client->id)->firstOrFail();

        $this->actingAs($user)
            ->post(route('client.inventory.opnames.cancel', $opname))
            ->assertRedirect(route('client.inventory.opnames.show', $opname));

        $this->assertSame(StockOpnameStatus::CANCELLED->value, $opname->fresh()->status);

        $balanceA = StockBalance::withoutGlobalScopes()
            ->where('item_id', $itemA->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('20.00', (string) $balanceA->quantity);
    }

    private function seedClientWithTwoItems(string $code, string $email): array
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

        $itemA = new Item;
        $itemA->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'BRG-A',
            'name' => 'Mouse Wireless',
            'min_stock' => 2,
            'status' => 'Aktif',
        ])->save();

        $itemB = new Item;
        $itemB->forceFill([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'unit_id' => $unit->id,
            'code' => 'BRG-B',
            'name' => 'Keyboard Mekanis',
            'min_stock' => 2,
            'status' => 'Aktif',
        ])->save();

        $warehouse = new Warehouse;
        $warehouse->forceFill(['client_id' => $client->id, 'code' => 'GDG-01', 'name' => 'Gudang Utama', 'status' => 'Aktif'])->save();

        foreach ([[$itemA->id, 20], [$itemB->id, 10]] as [$itemId, $qty]) {
            $balance = new StockBalance;
            $balance->forceFill([
                'client_id' => $client->id,
                'item_id' => $itemId,
                'warehouse_id' => $warehouse->id,
                'quantity' => $qty,
            ])->save();
        }

        return [$client, $user, $itemA, $itemB, $warehouse];
    }
}