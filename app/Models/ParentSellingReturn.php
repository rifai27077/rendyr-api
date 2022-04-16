<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParentSellingReturn extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'parent_selling_return';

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
    // public function product()
    // {
    //     return $this->belongsTo(Product::class,'product_id');
    // }
    // public function payment()
    // {
    //     return $this->belongsTo(Payment::class,'payment_id');
    // }

}
