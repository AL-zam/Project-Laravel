<?php

namespace App\Enums;

enum OpnameItemStatus: string
{
    case BELUM_DICEK = 'Belum Dicek';
    case SESUAI = 'Sesuai';
    case LEBIH = 'Lebih';
    case KURANG = 'Kurang';

    public static function fromQuantities(float $systemQty, ?float $physicalQty): self
    {
        if ($physicalQty === null) {
            return self::BELUM_DICEK;
        }

        $diff = round($physicalQty - $systemQty, 2);

        if ($diff > 0) {
            return self::LEBIH;
        }

        if ($diff < 0) {
            return self::KURANG;
        }

        return self::SESUAI;
    }

    public function label(): string
    {
        return $this->value;
    }
}