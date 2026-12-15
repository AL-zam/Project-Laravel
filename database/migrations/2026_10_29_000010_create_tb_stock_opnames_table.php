<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_stock_opnames', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('warehouse_id');
            $table->unsignedInteger('user_id');
            $table->string('code', 50);
            $table->date('opname_date');
            $table->string('status', 20);
            $table->text('note')->nullable();
            $table->dateTime('confirmed_at')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->foreign('client_id')->references('id')->on('tb_clients');
            $table->foreign('warehouse_id')->references('id')->on('tb_warehouses');
            $table->foreign('user_id')->references('id')->on('tb_users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_stock_opnames');
    }
};