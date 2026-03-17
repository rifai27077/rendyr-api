<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariance extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'product_variances';

    // Guarded Column
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function variantCategory()
    {
        return $this->belongsTo(VariantCategory::class, 'variant_category_id', 'id');
    }

    // Has
    public function orderDetail()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function productXProductVariance()
    {
        return $this->hasMany(ProductXProductVariance::class);
    }
}
