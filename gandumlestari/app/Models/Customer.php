<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'code', 'name', 'phone', 'address', 'kecamatan', 'city', 'postal_code', 'sales_id'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $latest = static::latest('id')->first();
            $nextId = $latest ? $latest->id + 1 : 1;
            $model->code = 'CUST-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        });
    }

    public function sales()
    {
        return $this->belongsTo(Sales::class);
    }
}
