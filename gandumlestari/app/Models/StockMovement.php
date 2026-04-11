<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['product_id', 'type', 'qty', 'qty_unit', 'qty_remaining', 'date', 'description', 'supplier_id', 'warehouse'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::created(function ($movement) {
            $product = $movement->product;
            if ($movement->type === 'in') {
                $product->increment('stock', $movement->qty);
            } else {
                $product->decrement('stock', $movement->qty);
            }
        });
    }
}
