<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['code', 'name', 'warehouse', 'description', 'price', 'purchase_price', 'qty_per_unit', 'stock'];

    // Mutators untuk clean input dengan dots dan commas
    protected function price(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    protected function purchasePrice(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(
            set: fn ($value) => (int) str_replace(['.', ','], '', $value ?? 0),
        );
    }

    // Relationship dengan StockMovement
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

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
