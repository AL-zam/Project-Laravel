<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\StockTransaction;
use App\Models\User;

class StockTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::ADMIN_CLIENT->value && $user->client_id !== null;
    }

    public function view(User $user, StockTransaction $transaction): bool
    {
        return $this->viewAny($user) && (int) $user->client_id === (int) $transaction->client_id;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, StockTransaction $transaction): bool
    {
        return false;
    }

    public function delete(User $user, StockTransaction $transaction): bool
    {
        return false;
    }
}