<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PickupOrder extends Model
{
    
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function workstate()
    {
        return $this->belongsTo(Workstate::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function itemType()
    {
        return $this->belongsTo(PickupItemType::class, 'item_type_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

}
