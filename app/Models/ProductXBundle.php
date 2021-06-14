<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductXBundle extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'product_x_bundle';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function parentProduct()
    {
        return $this->belongsTo(Product::class)->where('is_bundle', 1);
    }

    public function contentProduct()
    {
        return $this->belongsTo(Product::class)->where('is_bundle', '!=', 1);
    }

}
