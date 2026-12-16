<?php

namespace Tests\Unit\Services;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Item;
use App\Models\User;
use App\Services\AuditLogService;
use App\Support\ClientContext;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuditLogServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('tb_audit_logs');
        Schema::dropIfExists('tb_users');

        Schema::create('tb_users', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('client_id')->nullable();
        });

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
            $table->dateTime('created_at')->nullable();
        });

        DB::table('tb_users')->insert([
            'id' => 1,
            'client_id' => 10,
        ]);

        $client = new Client();
        $client->forceFill(['id' => 10]);
        app(ClientContext::class)->setClient($client);
    }

    protected function tearDown(): void
    {
        app(ClientContext::class)->clear();

        Schema::dropIfExists('tb_audit_logs');
        Schema::dropIfExists('tb_users');

        parent::tearDown();
    }

    public function test_it_records_audit_log_with_uppercase_action_and_values(): void
    {
        $user = new User();
        $user->forceFill(['id' => 1, 'client_id' => 10]);

        $item = new Item();
        $item->forceFill(['id' => 25, 'client_id' => 10]);

        $log = app(AuditLogService::class)->record(
            $user,
            'create',
            $item,
            'Barang berhasil ditambahkan',
            ['name' => 'Barang lama'],
            ['name' => 'Laptop']
        );

        $this->assertInstanceOf(AuditLog::class, $log);
        $this->assertSame(10, (int) $log->client_id);
        $this->assertSame(1, (int) $log->user_id);
        $this->assertSame('CREATE', $log->action);
        $this->assertSame(Item::class, $log->entity_type);
        $this->assertSame(25, (int) $log->entity_id);
        $this->assertSame('Barang berhasil ditambahkan', $log->description);
        $this->assertSame(['name' => 'Barang lama'], $log->old_value);
        $this->assertSame(['name' => 'Laptop'], $log->new_value);

        $this->assertDatabaseHas('tb_audit_logs', [
            'client_id' => 10,
            'user_id' => 1,
            'action' => 'CREATE',
            'entity_id' => 25,
        ]);
    }

    public function test_it_uses_user_client_when_entity_client_is_null(): void
    {
        $user = new User();
        $user->forceFill(['id' => 1, 'client_id' => 10]);

        $item = new Item();
        $item->forceFill(['id' => 30, 'client_id' => null]);

        $log = app(AuditLogService::class)->record(
            $user,
            'update',
            $item
        );

        $this->assertSame(10, (int) $log->client_id);
        $this->assertSame('UPDATE', $log->action);
    }

    public function test_audit_log_cannot_be_updated(): void
    {
        $log = new AuditLog();

        $log->forceFill([
            'client_id' => 10,
            'user_id' => 1,
            'action' => 'CREATE',
            'entity_type' => Item::class,
            'entity_id' => 25,
        ]);

        $log->save();

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Audit log tidak boleh diubah.');

        $log->update(['action' => 'UPDATE']);
    }

    public function test_audit_log_cannot_be_deleted(): void
    {
        $log = new AuditLog();

        $log->forceFill([
            'client_id' => 10,
            'user_id' => 1,
            'action' => 'CREATE',
            'entity_type' => Item::class,
            'entity_id' => 25,
        ]);

        $log->save();

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Audit log tidak boleh dihapus.');

        $log->delete();
    }
}