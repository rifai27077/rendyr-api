<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailSellingReturn extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'detail_selling_returns';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Has
    // public function payments()
    // {
    //     return $this->hasMany(Payment::class);
    // }

    // belongsTo
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    public function payment()
    {
        return $this->belongsTo(Payment::class,'payment_id');
    }
    public function paymentDetail()
    {
        return $this->belongsTo(OrderDetail::class,'payment_detail_id');
    }
    public function sellingReturn()
    {
        return $this->belongsTo(SellingReturn::class,'selling_return_id');
    }

}
