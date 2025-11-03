<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductMaterialUnit extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'product_material_units';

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

    public function productMaterial()
    {
        return $this->belongsTo(ProductMaterial::class);
    }

    public function uom()
    {
        return $this->belongsTo(Uom::class);
    }

    public function productXProductMaterials()
    {
        return $this->hasMany(ProductXProductMaterial::class);
    }

}
