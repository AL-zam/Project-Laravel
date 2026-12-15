<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;

class ClientContext
{
    private ?Client $client = null;

    private ?User $user = null;

    public function setUser(?User $user): void
    {
        $this->user = $user;
        $this->client = $user?->client;
    }

    public function setClient(?Client $client): void
    {
        $this->client = $client;
    }

    public function user(): ?User
    {
        return $this->user;
    }

    public function client(): ?Client
    {
        return $this->client;
    }

    public function clientId(): ?int
    {
        return $this->client?->id;
    }

    public function isPlatformAdmin(): bool
    {
        return $this->user !== null
            && $this->user->client_id === null
            && $this->user->role === UserRole::PLATFORM_ADMIN->value;
    }

    public function hasClient(): bool
    {
        return $this->client !== null;
    }

    public function clear(): void
    {
        $this->user = null;
        $this->client = null;
    }
}