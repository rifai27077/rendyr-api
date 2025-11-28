<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductXProductMaterial extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'product_x_product_material';

    // Mass Assignment
    protected $guarded = [];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // public function productMaterial()
    // {
    //     return $this->belongsTo(ProductMaterial::class);
    // }

    public function productMaterial()
    {
        return $this->belongsTo(ProductMaterial::class, 'product_material_id')->withTrashed();
    }


    public function productMaterialUnit()
    {
        return $this->belongsTo(ProductMaterialUnit::class, 'product_material_unit_id');
    }

    public function inventory()
    {
        return $this->hasOneThrough(Inventory::class, ProductMaterial::class, 'id', 'product_material_id', 'product_material_id', 'id');
    }
}
