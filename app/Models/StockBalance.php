<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class StockBalance extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_stock_balances';

    protected $fillable = [
        'item_id',
        'warehouse_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
}
