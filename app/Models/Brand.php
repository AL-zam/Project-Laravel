<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_brands';

    protected $fillable = [
        'name',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(Item::class, 'brand_id');
    }
}
