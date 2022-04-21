<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SellingReturn extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'selling_returns';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Has
    public function detailSellingReturn()
    {
        return $this->hasMany(DetailSellingReturn::class);
    }
    public function stockReturn()
    {
        return $this->hasMany(ReturnStock::class);
    }
    public function sellingExchange()
    {
        return $this->hasMany(ExchangeReturn::class);
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class,'outlet_id');
    }

    // belongsTo
    // public function product()
    // {
    //     return $this->belongsTo(Product::class,'product_id');
    // }
    // public function payment()
    // {
    //     return $this->belongsTo(Payment::class,'payment_id');
    // }

}
