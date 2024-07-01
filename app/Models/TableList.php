<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TableList extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'table_list';

    // Mass Assignment 
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Has
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

}