<?php

namespace App\Enums;

enum StockTransactionType: string
{
    case OPENING = 'OPENING';
    case IN = 'IN';
    case OUT = 'OUT';
    case TRANSFER_OUT = 'TRANSFER_OUT';
    case TRANSFER_IN = 'TRANSFER_IN';
    case ADJUSTMENT = 'ADJUSTMENT';

    public function label(): string
    {
        return match ($this) {
            self::OPENING => 'Stok Awal',
            self::IN => 'Barang Masuk',
            self::OUT => 'Barang Keluar',
            self::TRANSFER_OUT => 'Transfer Keluar',
            self::TRANSFER_IN => 'Transfer Masuk',
            self::ADJUSTMENT => 'Penyesuaian Stok',
        };
    }
}