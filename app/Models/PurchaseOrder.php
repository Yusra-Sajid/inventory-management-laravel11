<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = ['supplier_id', 'order_month', 'order_year', 'status'];
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
    public function getTotalOrderCostAttribute()
    {
        return $this->orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_cost;
        });
    }
}
