<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'qty', 'unit', 'price', 
        'discount_percent', 'discount_amount', 'tax_amount', 'subtotal'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
