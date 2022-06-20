<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OutletXUom extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Definisikan Table
    protected $table = 'outlet_x_uom';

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

    public function uom()
    {
        return $this->belongsTo(Uom::class);
    }

   
   
}