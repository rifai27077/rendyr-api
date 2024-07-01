<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'employees';

    // Mass Assignment 
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Belongs
    // public function stockOpname()
    // {
    //     return $this->hasMany(StockOpname::class);
    // }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // // has
    // public function orders()
    // {
    //     return $this->hasMany(Order::class);
    // }

}