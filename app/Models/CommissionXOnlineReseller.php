<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommissionXOnlineReseller extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'commission_x_online_reseller';

    // Mass Assignment
    protected $guarded = [];

    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function commission()
    {
        return $this->belongsTo(Commission::class);
    }

    public function onlineReseller()
    {
        return $this->belongsTo(OnlineReseller::class);
    }

}
