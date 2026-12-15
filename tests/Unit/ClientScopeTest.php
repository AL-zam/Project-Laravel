<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\Item;
use App\Support\ClientContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class ClientScopeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('tb_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->string('name');
        });

        DB::table('tb_items')->insert([
            ['client_id' => 1, 'name' => 'Barang Client A'],
            ['client_id' => 2, 'name' => 'Barang Client B'],
        ]);

        app()->instance(ClientContext::class, new ClientContext());
    }

    public function test_without_client_context_no_items_are_visible(): void
    {
        $this->assertSame(0, Item::count());
    }

    public function test_only_current_client_items_are_visible(): void
    {
        $client = new Client();
        $client->id = 1;

        app(ClientContext::class)->setClient($client);

        $items = Item::all();

        $this->assertCount(1, $items);
        $this->assertSame('Barang Client A', $items->first()->name);
    }
}
