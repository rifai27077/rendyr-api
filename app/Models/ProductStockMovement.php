<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductStockMovement extends Model
{
    protected $fillable = [
        'outlet_id',
        'product_id',
        'quantity',
        'type',
        'reference_id',
        'reference_table',
        'description',
    ];

    // Relasi opsional
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
