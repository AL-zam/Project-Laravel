<?php

namespace App\Policies;

use App\Models\User;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->client_id !== null
            && $user->role === 'Admin Client'
            && $user->status === 'Aktif'
            && $user->client?->status === 'Aktif';
    }
}
