<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_warehouses';

    protected $fillable = [
        'code',
        'name',
        'location',
        'description',
    ];

    public function stockBalances()
    {
        return $this->hasMany(StockBalance::class, 'warehouse_id');
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'warehouse_id');
    }

    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class, 'warehouse_id');
    }
}
