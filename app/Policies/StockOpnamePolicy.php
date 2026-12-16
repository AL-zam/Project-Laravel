<?php

namespace App\Policies;

use App\Enums\StockOpnameStatus;
use App\Enums\UserRole;
use App\Models\StockOpname;
use App\Models\User;

class StockOpnamePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::ADMIN_CLIENT->value && $user->client_id !== null;
    }

    public function view(User $user, StockOpname $opname): bool
    {
        return $this->viewAny($user) && (int) $user->client_id === (int) $opname->client_id;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, StockOpname $opname): bool
    {
        return $this->view($user, $opname) && $opname->status === StockOpnameStatus::DRAFT->value;
    }

    public function confirm(User $user, StockOpname $opname): bool
    {
        return $this->update($user, $opname);
    }

    public function cancel(User $user, StockOpname $opname): bool
    {
        return $this->update($user, $opname);
    }
}