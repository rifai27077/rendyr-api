<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuType extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'menu_types';

    // Mass Assignment 
    protected $guarded = [];

<<<<<<< HEAD
    // relation
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    

}
=======

    /**
     * Eloquent Relation
     */


    // Belongs

    // Has

}
>>>>>>> 301ef7ab69b85574499432c46da44d81afe7d656
