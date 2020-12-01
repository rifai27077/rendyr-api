<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'menus';

    // Mass Assignment 
    protected $guarded = [];

    // relation
    public function menuXRole()
    {
        return $this->hasMany(MenuXRole::class);
    }

    public function menuType()
    {
        return $this->hasMany(MenuType::class);
    }

    

}