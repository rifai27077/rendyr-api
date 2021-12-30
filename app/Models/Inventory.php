<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'inventories';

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

    public function stockOpname()
    {
        return $this->hasMany(StockOpname::class);
    }
    
    public function detailStockOpname()
    {
        return $this->hasMany(DetailStockOpname::class);
    }

    // public function product()
    // {
    //     return $this->belongsTo(Product::class);
    // }

    public function productMaterial()
    {
        return $this->belongsTo(ProductMaterial::class);
    }

    public function uom()
    {
        return $this->belongsTo(Uom::class);
    }

}
