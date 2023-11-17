<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Region extends Model
{

    use SoftDeletes;

    public function outlet()
    {
        return $this->hasMany(Outlet::class);
    }
}
