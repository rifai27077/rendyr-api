<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class NavbarMenu extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'navbar_menu_ids';

    // Mass Assignment
    protected $guarded = [];

    /**
     * Eloquent Relation
     */


    // belongs
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

}
