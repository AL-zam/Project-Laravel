<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class TenantPolicy
{
    protected function canUseTenant(User $user): bool
    {
        return $user->role === UserRole::ADMIN_CLIENT->value
            && $user->client_id !== null
            && $user->client?->status === 'Aktif';
    }

    protected function ownsRecord(User $user, Model $record): bool
    {
        return $this->canUseTenant($user)
            && (int) $record->client_id === (int) $user->client_id;
    }
}
