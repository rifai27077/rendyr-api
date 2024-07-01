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

    /**
     * Eloquent Relation
     */


    // has
    public function menuXRole()
    {
        return $this->hasMany(MenuXRole::class);
    }

    // belongs
    public function menuGroup()
    {
        return $this->belongsTo(MenuGroup::class);
    }

    public function menuType()
    {
        return $this->belongsTo(MenuType::class);
    }

}
