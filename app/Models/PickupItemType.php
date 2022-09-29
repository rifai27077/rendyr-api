<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PickupItemType extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function pickupOrder()
    {
        return $this->hasMany(PickupOrder::class);
    }
    
}
