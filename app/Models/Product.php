<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'quantity',
        'price',
    ];

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
