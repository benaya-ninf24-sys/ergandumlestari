<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['code', 'name', 'warehouse', 'description', 'price', 'qty'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $latest = static::latest('id')->first();
            $nextId = $latest ? $latest->id + 1 : 1;
            $model->code = 'PROD-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        });
    }
}
