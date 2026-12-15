
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_clients', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 30);
            $table->string('name', 150);
            $table->text('address');
            $table->string('contact', 50);
            $table->string('status', 20);
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_clients');
    }
};
