<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = ['code', 'name', 'phone', 'is_active'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $latest = static::latest('id')->first();
            $nextId = $latest ? $latest->id + 1 : 1;
            $model->code = 'SLS-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        });
    }
}
