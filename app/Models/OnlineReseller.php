<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class OnlineReseller extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'online_resellers';

    // Mass Assignment
    protected $guarded = [];

    public function commissionXOnlineReseller()
    {
        return $this->hasMany(CommissionXOnlineReseller::class);
    }

    public function commissionXProduct()
    {
        return $this->hasManyThrough(CommissionXProduct::class, CommissionXOnlineReseller::class, 'online_reseller_id', 'id', 'id', 'commission_id');
    }

    public function commissions()
    {
        return $this->hasManyThrough(Commission::class, CommissionXOnlineReseller::class, 'online_reseller_id', 'id', 'id', 'commission_id');
    }
    
    public function OrderDetail()
    {
        return $this->hasMany(OrderDetail::class);
    }

}
