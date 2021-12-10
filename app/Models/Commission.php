<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Commission extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'commissions';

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
    public function commissionXProduct()
    {
        return $this->hasOne(CommissionXProduct::class);
    }

    public function product()
    {
        return $this->hasManyThrough(Product::class, CommissionXProduct::class, 'commission_id', 'id', 'id', 'product_id')
            ->select(['products.id', 'products.name', 'products.image', 'products.sales_price', 'products.product_category_id']);
    }

    public function employee()
    {
        return $this->hasManyThrough(User::class, CommissionXEmployee::class, 'commission_id', 'id', 'id', 'employee_id')
            ->select(['users.id', 'users.name', 'users.profile_image']);
    }

}
