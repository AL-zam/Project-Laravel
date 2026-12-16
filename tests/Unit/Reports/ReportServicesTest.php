<?php

namespace Tests\Unit\Reports;

use App\Models\Client;
use App\Services\Reports\StockReportService;
use App\Services\Reports\StockMovementReportService;
use App\Services\Reports\WarehouseTransferReportService;
use App\Support\ClientContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReportServicesTest extends TestCase
{
    private ClientContext $context;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            'tb_stock_transactions',
            'tb_stock_balances',
            'tb_users',
            'tb_warehouses',
            'tb_units',
            'tb_items',
            'tb_categories',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('tb_categories', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->string('name');
        });

        Schema::create('tb_units', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->string('name');
            $table->string('symbol');
        });

        Schema::create('tb_items', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('unit_id');
            $table->string('code');
            $table->string('name');
            $table->decimal('min_stock', 15, 2);
        });

        Schema::create('tb_warehouses', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->string('code');
            $table->string('name');
        });

        Schema::create('tb_users', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('client_id')->nullable();
            $table->string('name');
        });

        Schema::create('tb_stock_balances', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->decimal('quantity', 15, 2);
        });

        Schema::create('tb_stock_transactions', function ($table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('type');
            $table->decimal('quantity', 15, 2);
            $table->string('reference_code')->nullable();
            $table->string('source')->nullable();
            $table->string('destination')->nullable();
            $table->string('purpose')->nullable();
            $table->text('note')->nullable();
            $table->dateTime('occurred_at');
            $table->decimal('balance_after', 15, 2)->nullable();
        });

        DB::table('tb_categories')->insert([
            ['id' => 1, 'client_id' => 1, 'name' => 'Elektronik'],
            ['id' => 2, 'client_id' => 2, 'name' => 'Lainnya'],
        ]);

        DB::table('tb_units')->insert([
            ['id' => 1, 'client_id' => 1, 'name' => 'Unit', 'symbol' => 'PCS'],
            ['id' => 2, 'client_id' => 2, 'name' => 'Unit', 'symbol' => 'PCS'],
        ]);

        DB::table('tb_items')->insert([
            ['id' => 1, 'client_id' => 1, 'category_id' => 1, 'unit_id' => 1, 'code' => 'BRG001', 'name' => 'Laptop', 'min_stock' => 5],
            ['id' => 2, 'client_id' => 1, 'category_id' => 1, 'unit_id' => 1, 'code' => 'BRG002', 'name' => 'Mouse', 'min_stock' => 5],
            ['id' => 3, 'client_id' => 2, 'category_id' => 2, 'unit_id' => 2, 'code' => 'BRG003', 'name' => 'Keyboard', 'min_stock' => 5],
        ]);

        DB::table('tb_warehouses')->insert([
            ['id' => 1, 'client_id' => 1, 'code' => 'GDG01', 'name' => 'Gudang A'],
            ['id' => 2, 'client_id' => 2, 'code' => 'GDG02', 'name' => 'Gudang B'],
        ]);

        DB::table('tb_users')->insert([
            ['id' => 1, 'client_id' => 1, 'name' => 'Admin A'],
            ['id' => 2, 'client_id' => 2, 'name' => 'Admin B'],
        ]);

        DB::table('tb_stock_balances')->insert([
            ['client_id' => 1, 'item_id' => 1, 'warehouse_id' => 1, 'quantity' => 0],
            ['client_id' => 1, 'item_id' => 2, 'warehouse_id' => 1, 'quantity' => 3],
            ['client_id' => 2, 'item_id' => 3, 'warehouse_id' => 2, 'quantity' => 99],
        ]);

        DB::table('tb_stock_transactions')->insert([
            ['client_id' => 1, 'item_id' => 1, 'warehouse_id' => 1, 'user_id' => 1, 'type' => 'IN', 'quantity' => 5, 'occurred_at' => '2026-12-01 10:00:00'],
            ['client_id' => 1, 'item_id' => 1, 'warehouse_id' => 1, 'user_id' => 1, 'type' => 'OUT', 'quantity' => 2, 'occurred_at' => '2026-12-02 10:00:00'],
            ['client_id' => 1, 'item_id' => 2, 'warehouse_id' => 1, 'user_id' => 1, 'type' => 'OPENING', 'quantity' => 3, 'occurred_at' => '2026-12-03 10:00:00'],
            ['client_id' => 1, 'item_id' => 1, 'warehouse_id' => 1, 'user_id' => 1, 'type' => 'TRANSFER_OUT', 'quantity' => 1, 'occurred_at' => '2026-12-04 10:00:00'],
            ['client_id' => 1, 'item_id' => 1, 'warehouse_id' => 1, 'user_id' => 1, 'type' => 'TRANSFER_IN', 'quantity' => 1, 'occurred_at' => '2026-12-05 10:00:00'],
            ['client_id' => 2, 'item_id' => 3, 'warehouse_id' => 2, 'user_id' => 2, 'type' => 'IN', 'quantity' => 99, 'occurred_at' => '2026-12-06 10:00:00'],
        ]);

        $this->context = new ClientContext();
        $client = new Client();
        $client->forceFill(['id' => 1]);
        $this->context->setClient($client);
    }

    protected function tearDown(): void
    {
        foreach ([
            'tb_stock_transactions',
            'tb_stock_balances',
            'tb_users',
            'tb_warehouses',
            'tb_units',
            'tb_items',
            'tb_categories',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        parent::tearDown();
    }

    public function test_stock_report_filters_client_and_calculates_summary(): void
    {
        $service = new StockReportService($this->context);

        $rows = $service->getReport();
        $summary = $service->getSummary();

        $this->assertCount(2, $rows);
        $this->assertSame('Habis', $rows->firstWhere('item_id', 1)->stock_status);
        $this->assertSame('Menipis', $rows->firstWhere('item_id', 2)->stock_status);
        $this->assertSame(2, $summary['total_items']);
        $this->assertEquals(3, $summary['total_quantity']);
        $this->assertSame(1, $summary['low_stock']);
        $this->assertSame(1, $summary['out_of_stock']);

        $filtered = $service->getReport(['search' => 'Laptop']);
        $this->assertCount(1, $filtered);
        $this->assertSame('BRG001', $filtered->first()->item_code);
    }

    public function test_stock_movement_report_filters_in_out_and_item_history(): void
    {
        $service = new StockMovementReportService($this->context);

        $rows = $service->getInOutReport();
        $history = $service->getItemHistory(1);

        $this->assertCount(2, $rows);
        $this->assertCount(4, $history);
        $this->assertEquals(
            ['IN', 'OUT'],
            $rows->pluck('type')->all()
        );

        $filtered = $service->getInOutReport(['type' => 'OUT']);
        $this->assertCount(1, $filtered);
        $this->assertSame('OUT', $filtered->first()->type);
    }

    public function test_warehouse_transfer_report_only_returns_client_transfers(): void
    {
        $service = new WarehouseTransferReportService($this->context);

        $rows = $service->getReport();

        $this->assertCount(2, $rows);
        $this->assertEquals(
            ['TRANSFER_OUT', 'TRANSFER_IN'],
            $rows->pluck('type')->all()
        );

        $filtered = $service->getReport(['item_id' => 1]);
        $this->assertCount(2, $filtered);
    }

    public function test_report_services_reject_missing_client_context(): void
    {
        $context = new ClientContext();

        $this->expectException(\RuntimeException::class);

        (new StockReportService($context))->getReport();
    }
}
