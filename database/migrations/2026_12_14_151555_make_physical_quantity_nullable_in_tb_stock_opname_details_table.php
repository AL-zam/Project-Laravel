<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_stock_opname_details', function (Blueprint $table) {
            $table->decimal('physical_quantity', 15, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('tb_stock_opname_details', function (Blueprint $table) {
            $table->decimal('physical_quantity', 15, 2)->nullable(false)->change();
        });
    }
};