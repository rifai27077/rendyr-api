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


    // Has
    public function detailOrder()
    {
        return $this->hasMany(ProductVariance::class);
    }

    // belongs to
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }


}
