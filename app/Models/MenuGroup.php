<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuGroup extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'menu_groups';

    // Mass Assignment
    protected $guarded = [];

    /**
     * Eloquent Relation
     */

    // has
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function modeXMenuGroups()
    {
        return $this->hasMany(ModeXMenuGroup::class);
    }

}
