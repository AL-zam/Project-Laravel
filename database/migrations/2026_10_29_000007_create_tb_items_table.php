<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('brand_id');
            $table->unsignedInteger('unit_id');
            $table->string('code', 50);
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('min_stock', 15, 2);
            $table->string('status', 20);
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->foreign('client_id')->references('id')->on('tb_clients');
            $table->foreign('category_id')->references('id')->on('tb_categories');
            $table->foreign('brand_id')->references('id')->on('tb_brands');
            $table->foreign('unit_id')->references('id')->on('tb_units');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_items');
    }
};