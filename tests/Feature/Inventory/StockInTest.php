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
use App\Support\SubmissionToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockInTest extends TestCase
{
    use RefreshDatabase;

    public function test_barang_masuk_menambah_saldo_dan_menyimpan_sumber_serta_keperluan(): void
    {
        $this->withoutVite();

        [$client, $user, $item, $warehouse] = $this->seedClientData('CL-A', 'budi@majujaya.id');

        $response = $this->actingAs($user)
            ->post(route('client.inventory.stock-in.store'), [
                'occurred_at' => now()->toDateString(),
                'item_id' => $item->id,
                'warehouse_id' => $warehouse->id,
                'quantity' => 10,
                'source' => 'CV Sumber Rejeki',
                'purpose' => 'Pengadaan rutin',
                'note' => 'Surat jalan SJ-101',
            ]);

        $transaction = StockTransaction::withoutGlobalScopes()->where('client_id', $client->id)->firstOrFail();

        $response->assertRedirect(route('client.inventory.stock-in.show', $transaction));

        $this->assertSame(StockTransactionType::IN->value, $transaction->type);
        $this->assertSame('CV Sumber Rejeki', $transaction->source);
        $this->assertSame('Pengadaan rutin', $transaction->purpose);
        $this->assertSame('10.00', (string) $transaction->balance_after);

        $balance = StockBalance::withoutGlobalScopes()
            ->where('item_id', $item->id)
            ->where('warehouse_id', $warehouse->id)
            ->firstOrFail();

        $this->assertSame('10.00', (string) $balance->quantity);
    }

    public function test_menolak_double_submit_dengan_token_yang_sama(): void
    {
        [$client, $user, $item, $warehouse] = $this->seedClientData('CL-A', 'budi@majujaya.id');

        $this->actingAs($user)->get(route('client.inventory.stock-in.create'));
        $token = SubmissionToken::issue('stock_in');

        $payload = [
            'occurred_at' => now()->toDateString(),
            'item_id' => $item->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 5,
            'source' => 'CV Sumber Rejeki',
            'purpose' => 'Pengadaan',
            'submission_token' => $token,
        ];

        $this->actingAs($user)->post(route('client.inventory.stock-in.store'), $payload)->assertRedirect();
        $this->actingAs($user)->post(route('client.inventory.stock-in.store'), $payload)
            ->assertRedirect(route('client.inventory.stock-in.index'))
            ->assertSessionHas('error');

        $this->assertSame(1, StockTransaction::withoutGlobalScopes()->where('client_id', $client->id)->count());
    }

    private function seedClientData(string $code, string $email): array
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
            'name' => 'Laptop '.$code,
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