<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReturnStock extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'return_stocks';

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
    public function sellingReturn()
    {
        return $this->belongsTo(SellingReturn::class,'selling_return_id');
    }

}
