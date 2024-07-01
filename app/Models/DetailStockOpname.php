<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailStockOpname extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'detail_stock_opname';

    // Mass Assignment 
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Inventory::class,'product_material_id');
    }

}