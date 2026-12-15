<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\BelongsToClient;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;
    use BelongsToClient;

    protected $table = 'tb_units';

    protected $fillable = [
        'name',
        'symbol',
    ];

    public function items()
    {
        return $this->hasMany(Item::class, 'unit_id');
    }
}
