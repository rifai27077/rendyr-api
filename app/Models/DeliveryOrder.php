<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryOrder extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'delivery_orders';

    // Mass Assignment
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

}
