<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class StockTransaction extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_stock_transactions';

    const UPDATED_AT = null;

    protected $fillable = [
        'item_id',
        'warehouse_id',
        'user_id',
        'type',
        'quantity',
        'reference_code',
        'source',
        'destination',
        'purpose',
        'note',
        'occurred_at',
        'balance_after',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'occurred_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Transaksi stok tidak boleh diubah.');
        });

        static::deleting(function () {
            throw new LogicException('Transaksi stok tidak boleh dihapus.');
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
