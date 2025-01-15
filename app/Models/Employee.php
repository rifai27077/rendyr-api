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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function commissionXEmployees()
    {
        return $this->hasMany(CommissionXEmployee::class);
    }
}
