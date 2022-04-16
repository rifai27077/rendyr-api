<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'payments';

    // Mass Assignment 
    protected $guarded = [];


    /**
     * Eloquent Relation
     */

    //  has
    public function sellingReturn()
    {
        return $this->belongsTo(SellingReturn::class);
    }


    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }


    // Has

}