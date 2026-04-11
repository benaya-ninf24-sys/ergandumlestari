<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'qty', 'unit', 'price', 'hpp',
        'discount_percent', 'discount_amount', 'tax_amount', 'subtotal'
    ];

    // Mutators untuk clean input dengan dots dan commas
    protected function price(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    protected function discountAmount(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    protected function taxAmount(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
