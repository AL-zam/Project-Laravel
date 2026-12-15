<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_items';

    protected $fillable = [
        'category_id',
        'brand_id',
        'unit_id',
        'code',
        'name',
        'description',
        'min_stock',
    ];

    protected function casts(): array
    {
        return [
            'min_stock' => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function stockBalances()
    {
        return $this->hasMany(StockBalance::class, 'item_id');
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'item_id');
    }

    public function stockOpnameDetails()
    {
        return $this->hasMany(StockOpnameDetail::class, 'item_id');
    }
}
