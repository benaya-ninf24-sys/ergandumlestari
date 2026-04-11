<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id', 'payment_date', 'amount', 'payment_method', 'reference_number', 'notes'];

    // Mutator untuk clean input dengan dots dan commas
    protected function amount(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Sihir Update Sisa Piutang Otomatis
    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($payment) {
            $order = $payment->order;
            // Kurangi sisa tagihan di tabel Order
            $order->remaining_balance -= $payment->amount;
            
            // Opsional: Kalau sisanya udah 0 atau minus, ubah statusnya jadi Lunas
            if ($order->remaining_balance <= 0) {
                $order->remaining_balance = 0; // Biar gak minus kalau bayarnya kelebihan
                // Kalau kamu punya kolom payment_status di order, bisa diupdate di sini.
            }
            
            $order->save();
        });
    }
}
