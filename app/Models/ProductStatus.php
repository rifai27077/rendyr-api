<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductStatus extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'product_statuses';

    // Guarded Column
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Has
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }


}
