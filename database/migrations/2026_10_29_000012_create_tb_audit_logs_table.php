<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_audit_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->unsignedInteger('user_id');
            $table->string('action', 100);
            $table->string('entity_type', 100);
            $table->unsignedInteger('entity_id');
            $table->text('description')->nullable();
            $table->json('old_value')->nullable();
            $table->json('new_value')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->dateTime('created_at');

            $table->foreign('client_id')->references('id')->on('tb_clients');
            $table->foreign('user_id')->references('id')->on('tb_users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_audit_logs');
    }
};