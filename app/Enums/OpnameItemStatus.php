<?php

namespace App\Enums;

enum OpnameItemStatus: string
{
    case BELUM_DICEK = 'Belum Dicek';
    case SESUAI = 'Sesuai';
    case KURANG = 'Kurang';
    case LEBIH = 'Lebih';

    public function label(): string
    {
        return $this->value;
    }
}