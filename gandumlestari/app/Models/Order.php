<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'date', 'customer_id', 'warehouse', 'sales_id', 
        'status', 'reference_number', 'branch', 'billing_address', 
        'shipping_address', 'currency', 'has_tax', 'is_tax_included',
        'sub_total', 'discount_total', 'tax_total', 'grand_total', 'notes'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $latest = static::latest('id')->first();
            $nextId = $latest ? $latest->id + 1 : 1;
            $model->order_number = 'INV-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
