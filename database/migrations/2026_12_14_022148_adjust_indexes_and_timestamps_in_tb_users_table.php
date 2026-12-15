<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_users', function (Blueprint $table) {
            $table->unique('email', 'uq_users_email');
            $table->index('role', 'idx_users_role');

            $table->dateTime('created_at')
                ->useCurrent()
                ->change();

            $table->dateTime('updated_at')
                ->useCurrent()
                ->useCurrentOnUpdate()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('tb_users', function (Blueprint $table) {
            $table->dropUnique('uq_users_email');
            $table->dropIndex('idx_users_role');

            $table->dateTime('created_at')
                ->default(null)
                ->change();

            $table->dateTime('updated_at')
                ->default(null)
                ->change();
        });
    }
};