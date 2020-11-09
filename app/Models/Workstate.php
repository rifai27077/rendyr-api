<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workstate extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'workstates';

    // Guarded Column
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function workstateType()
    {
        return $this->belongsTo(WorkstateType::class);
    }


    // Has
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function orderDeliveries()
    {
        return $this->hasMany(OrderDelivery::class);
    }

    public function orderServices()
    {
        return $this->hasMany(OrderService::class);
    }

}
