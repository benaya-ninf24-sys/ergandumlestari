<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'date', 'due_date', 'customer_id', 'warehouse', 'sales_id', 
        'status', 'reference_number', 'branch', 'billing_address', 
        'shipping_address', 'currency', 'has_tax', 'is_tax_included',
        'sub_total', 'discount_total', 'tax_total', 'price_before_tax', 'price_including_tax', 'grand_total', 'total_profit', 'remaining_balance', 'notes'
    ];

    // Mutators untuk clean input dengan dots dan commas
    protected function taxTotal(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    protected function discountTotal(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $latest = static::latest('id')->first();
            $nextId = $latest ? $latest->id + 1 : 1;
            $model->order_number = 'INV-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
            // Set remaining_balance = grand_total saat membuat order baru
            $model->remaining_balance = $model->grand_total;
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function sales()
    {
        return $this->belongsTo(Sales::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
