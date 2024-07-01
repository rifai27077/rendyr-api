<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'vehicles';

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

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }


    // Has
    public function orderDeliveries()
    {
        return $this->hasMany(OrderDelivery::class);
    }

}