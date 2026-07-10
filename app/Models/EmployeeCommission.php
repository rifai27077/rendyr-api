<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeCommission extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'employee_commissions';

    // Mass Assignment
    protected $guarded = [];

    protected static function booted()
    {
        static::saved(function ($model) {
            \App\Helpers\EmployeeCommissionHelper::recalculateBalance($model->user_id, $model->outlet_id);
        });

        static::deleted(function ($model) {
            \App\Helpers\EmployeeCommissionHelper::recalculateBalance($model->user_id, $model->outlet_id);
        });

        static::restored(function ($model) {
            \App\Helpers\EmployeeCommissionHelper::recalculateBalance($model->user_id, $model->outlet_id);
        });
    }


    /**
     * Eloquent Relation
     */


    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetail()
    {
        return $this->belongsTo(OrderDetail::class);
    }

    public function commissionXEmployees()
    {
        return $this->hasMany(CommissionXEmployee::class, 'employee_id');
    }

}
