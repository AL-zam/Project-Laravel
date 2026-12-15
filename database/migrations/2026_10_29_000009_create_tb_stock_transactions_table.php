<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_stock_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->unsignedInteger('user_id');

            $table->enum('type', [
                'OPENING',
                'IN',
                'OUT',
                'TRANSFER_OUT',
                'TRANSFER_IN',
                'ADJUSTMENT'
            ]);

            $table->decimal('quantity', 15, 2);
            $table->string('reference_code', 50)->nullable();
            $table->string('source', 150)->nullable();
            $table->string('destination', 150)->nullable();
            $table->string('purpose', 255)->nullable();
            $table->text('note')->nullable();
            $table->dateTime('occurred_at');
            $table->decimal('balance_after', 15, 2);
            $table->dateTime('created_at');

            $table->foreign('client_id')->references('id')->on('tb_clients');
            $table->foreign('item_id')->references('id')->on('tb_items');
            $table->foreign('warehouse_id')->references('id')->on('tb_warehouses');
            $table->foreign('user_id')->references('id')->on('tb_users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_stock_transactions');
    }
};