<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerType extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'customer_types';

    // Guarded Column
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
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

}