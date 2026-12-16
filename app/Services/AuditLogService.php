<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogService
{
    public function record(
        ?User $user,
        string $action,
        Model $entity,
        ?string $description = null,
        ?array $oldValue = null,
        ?array $newValue = null
    ): AuditLog {
        // Saat Admin Platform mengubah data Client, catat client_id dari Client yang terdampak.
        $clientId = $entity instanceof Client
            ? $entity->getKey()
            : ($entity->getAttribute('client_id') ?? $user?->client_id);

        $log = new AuditLog;

        $log->forceFill([
            'client_id' => $clientId,
            'user_id' => $user?->id,
            'action' => strtoupper($action),
            'entity_type' => $entity::class,
            'entity_id' => $entity->getKey(),
            'description' => $description,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'ip_address' => request()->ip(),
        ]);

        $log->save();

        return $log;
    }
}
