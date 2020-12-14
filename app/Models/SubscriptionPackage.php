<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPackage extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'subscription_packages';

    // Mass Assignment 
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Belongs
    public function uom()
    {
        return $this->belongsTo(Uom::class);
    }

}