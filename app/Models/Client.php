<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $table = 'tb_clients';

    protected $fillable = [
        'code',
        'name',
        'address',
        'contact',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'client_id');
    }

    public function categories()
    {
        return $this->hasMany(Category::class, 'client_id');
    }

    public function brands()
    {
        return $this->hasMany(Brand::class, 'client_id');
    }

    public function units()
    {
        return $this->hasMany(Unit::class, 'client_id');
    }

    public function warehouses()
    {
        return $this->hasMany(Warehouse::class, 'client_id');
    }

    public function items()
    {
        return $this->hasMany(Item::class, 'client_id');
    }
}
