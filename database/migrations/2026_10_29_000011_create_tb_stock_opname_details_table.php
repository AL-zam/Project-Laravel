<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_stock_opname_details', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('opname_id');
            $table->unsignedInteger('item_id');
            $table->decimal('system_quantity', 15, 2);
            $table->decimal('physical_quantity', 15, 2);
            $table->decimal('difference_quantity', 15, 2);
            $table->string('status_barang', 20);
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->foreign('client_id')->references('id')->on('tb_clients');
            $table->foreign('opname_id')->references('id')->on('tb_stock_opnames');
            $table->foreign('item_id')->references('id')->on('tb_items');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_stock_opname_details');
    }
};