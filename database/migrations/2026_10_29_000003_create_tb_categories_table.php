
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id');
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('status', 20);
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->foreign('client_id')
                ->references('id')
                ->on('tb_clients');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_categories');
    }
};
