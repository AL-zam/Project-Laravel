<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class StockOpnameDetail extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_stock_opname_details';

    protected $fillable = [
        'opname_id',
        'item_id',
        'system_quantity',
        'physical_quantity',
        'difference_quantity',
        'status_barang',
    ];

    protected function casts(): array
    {
        return [
            'system_quantity' => 'decimal:2',
            'physical_quantity' => 'decimal:2',
            'difference_quantity' => 'decimal:2',
        ];
    }

    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class, 'opname_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
