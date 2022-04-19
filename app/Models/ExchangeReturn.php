<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExchangeReturn extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'exchange_returns';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // belongsTo
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
   
    public function sellingReturn()
    {
        return $this->belongsTo(SellingReturn::class,'selling_return_id');
    }

}
