<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_stock_balances', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->decimal('quantity', 15, 2);
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->foreign('client_id')->references('id')->on('tb_clients');
            $table->foreign('item_id')->references('id')->on('tb_items');
            $table->foreign('warehouse_id')->references('id')->on('tb_warehouses');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_stock_balances');
    }
};