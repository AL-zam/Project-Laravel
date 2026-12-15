<?php

namespace App\Enums;

enum UserRole: string
{
    case PLATFORM_ADMIN = 'Admin Platform';
    case ADMIN_CLIENT = 'Admin Client';

    public function label(): string
    {
        return $this->value;
    }
}