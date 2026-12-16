<?php

namespace App\Enums;

enum StockOpnameStatus: string
{
    case DRAFT = 'draft';
    case CONFIRMED = 'confirmed';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::CONFIRMED => 'Dikonfirmasi',
        };
    }
}