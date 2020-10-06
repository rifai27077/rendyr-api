<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'coupons';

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

    // Has
    public function orders()
    {
        return $this->hasOne(Order::class);
    }

}