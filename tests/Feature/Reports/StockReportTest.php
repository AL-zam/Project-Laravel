<?php

namespace Tests\Feature\Reports;

use App\Models\Client;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\User;
use App\Models\Warehouse;
use App\Support\ClientContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_report_only_displays_data_from_authenticated_client(): void
    {
        $clientA = Client::factory()->create();
        $userA = User::factory()->forClient($clientA->id)->create();

        $clientB = Client::factory()->create();
        $userB = User::factory()->forClient($clientB->id)->create();

        $context = app(ClientContext::class);

        $context->setUser($userA);

        $itemA = Item::factory()->create([
            'name' => 'Barang Client A',
            'code' => 'BRG-A001',
        ]);

        $warehouseA = Warehouse::factory()->create();

        StockBalance::factory()->create([
            'item_id' => $itemA->id,
            'warehouse_id' => $warehouseA->id,
            'quantity' => 12,
        ]);

        $context->setUser($userB);

        $itemB = Item::factory()->create([
            'name' => 'Barang Rahasia Client B',
            'code' => 'BRG-B001',
        ]);

        $warehouseB = Warehouse::factory()->create();

        StockBalance::factory()->create([
            'item_id' => $itemB->id,
            'warehouse_id' => $warehouseB->id,
            'quantity' => 99,
        ]);

        $context->setUser($userA);

        $response = $this->actingAs($userA)
            ->get(route('client.reports.stock'));

        $response->assertOk();
        $response->assertSee('Barang Client A');
        $response->assertDontSee('Barang Rahasia Client B');
    }
}
