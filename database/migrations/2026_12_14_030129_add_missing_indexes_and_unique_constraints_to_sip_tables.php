
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Unique kode client
        Schema::table('tb_clients', function (Blueprint $table) {
            $table->unique('code', 'uq_clients_code');
        });

        // Unique nama kategori per client
        Schema::table('tb_categories', function (Blueprint $table) {
            $table->unique(
                ['client_id', 'name'],
                'uq_categories_client_name'
            );
        });

        // Unique nama merek per client
        Schema::table('tb_brands', function (Blueprint $table) {
            $table->unique(
                ['client_id', 'name'],
                'uq_brands_client_name'
            );
        });

        // Unique nama satuan per client
        Schema::table('tb_units', function (Blueprint $table) {
            $table->unique(
                ['client_id', 'name'],
                'uq_units_client_name'
            );
        });

        // Unique kode gudang per client
        Schema::table('tb_warehouses', function (Blueprint $table) {
            $table->unique(
                ['client_id', 'code'],
                'uq_warehouses_client_code'
            );
        });

        // Unique kode barang per client
        Schema::table('tb_items', function (Blueprint $table) {
            $table->unique(
                ['client_id', 'code'],
                'uq_items_client_code'
            );
        });

        // Satu saldo untuk setiap kombinasi barang dan gudang
        Schema::table('tb_stock_balances', function (Blueprint $table) {
            $table->unique(
                ['item_id', 'warehouse_id'],
                'uq_stock_balances_item_warehouse'
            );
        });

        // Unique kode stock opname per client
        Schema::table('tb_stock_opnames', function (Blueprint $table) {
            $table->unique(
                ['client_id', 'code'],
                'uq_stock_opnames_client_code'
            );
        });

        // Index kode referensi transaksi
        Schema::table('tb_stock_transactions', function (Blueprint $table) {
            $table->index(
                'reference_code',
                'idx_stock_transactions_reference_code'
            );
        });

        // Index pencarian entitas pada audit log
        Schema::table('tb_audit_logs', function (Blueprint $table) {
            $table->index(
                ['entity_type', 'entity_id'],
                'idx_audit_logs_entity'
            );
        });
    }

    public function down(): void
    {
        Schema::table('tb_audit_logs', function (Blueprint $table) {
            $table->dropIndex('idx_audit_logs_entity');
        });

        Schema::table('tb_stock_transactions', function (Blueprint $table) {
            $table->dropIndex('idx_stock_transactions_reference_code');
        });

        Schema::table('tb_stock_opnames', function (Blueprint $table) {
            $table->dropUnique('uq_stock_opnames_client_code');
        });

        Schema::table('tb_stock_balances', function (Blueprint $table) {
            $table->dropUnique('uq_stock_balances_item_warehouse');
        });

        Schema::table('tb_items', function (Blueprint $table) {
            $table->dropUnique('uq_items_client_code');
        });

        Schema::table('tb_warehouses', function (Blueprint $table) {
            $table->dropUnique('uq_warehouses_client_code');
        });

        Schema::table('tb_units', function (Blueprint $table) {
            $table->dropUnique('uq_units_client_name');
        });

        Schema::table('tb_brands', function (Blueprint $table) {
            $table->dropUnique('uq_brands_client_name');
        });

        Schema::table('tb_categories', function (Blueprint $table) {
            $table->dropUnique('uq_categories_client_name');
        });

        Schema::table('tb_clients', function (Blueprint $table) {
            $table->dropUnique('uq_clients_code');
        });
    }
};
