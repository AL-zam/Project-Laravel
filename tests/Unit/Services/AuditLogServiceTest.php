<?php

namespace Tests\Unit\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class AuditLogServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_record_creates_audit_log_with_correct_data(): void
    {
        $user = User::factory()->create();

        $log = app(AuditLogService::class)->record(
            $user,
            'create',
            $user,
            'Pengujian audit log',
            ['name' => 'Lama'],
            ['name' => 'Baru']
        );

        $this->assertDatabaseHas('tb_audit_logs', [
            'client_id' => $user->client_id,
            'user_id' => $user->id,
            'action' => 'CREATE',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'description' => 'Pengujian audit log',
        ]);

        $this->assertSame(['name' => 'Lama'], $log->old_value);
        $this->assertSame(['name' => 'Baru'], $log->new_value);
    }

    public function test_audit_log_cannot_be_updated(): void
    {
        $user = User::factory()->create();

        $log = AuditLog::factory()->create([
            'client_id' => $user->client_id,
            'user_id' => $user->id,
        ]);

        $this->expectException(LogicException::class);

        $log->description = 'Diubah';
        $log->save();
    }

    public function test_audit_log_cannot_be_deleted(): void
    {
        $user = User::factory()->create();

        $log = AuditLog::factory()->create([
            'client_id' => $user->client_id,
            'user_id' => $user->id,
        ]);

        $this->expectException(LogicException::class);

        $log->delete();
    }
}
