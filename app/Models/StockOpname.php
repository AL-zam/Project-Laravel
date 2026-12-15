<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_stock_opnames';

    protected $fillable = [
        'warehouse_id',
        'user_id',
        'code',
        'opname_date',
        'note',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'opname_date' => 'date',
            'confirmed_at' => 'datetime',
        ];
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details()
    {
        return $this->hasMany(StockOpnameDetail::class, 'opname_id');
    }
}
