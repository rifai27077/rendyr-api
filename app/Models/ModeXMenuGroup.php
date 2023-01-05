<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModeXMenuGroup extends Model
{
    use SoftDeletes;

    protected $table = 'mode_x_menu_groups';
    
}
