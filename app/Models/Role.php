<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'roles';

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


    // Has
    public function roleXPermissions()
    {
        return $this->hasMany(RoleXPermission::class);
    }

    public function menuXrole()
    {
        return $this->hasMany(MenuXRole::class);
    }

    public function userXRoles()
    {
        return $this->hasOne(Role::class);
    }

}