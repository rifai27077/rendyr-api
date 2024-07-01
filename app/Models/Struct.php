<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Struct extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'structs';

    // Mass Assignment 
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Has
    public function outlet()
    {
        return $this->hasOne(Outlet::class);
    }

}