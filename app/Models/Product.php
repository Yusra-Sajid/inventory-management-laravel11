<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'category',
        'unit_price',
        'current_stock',
        'supplier_id'
    ];
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
