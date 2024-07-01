<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'quotations';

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

    public function customerType()
    {
        return $this->belongsTo(CustomerType::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class)->withTrashed();
    }

    public function quotationDetails()
    {
        return $this->hasMany(QuotationDetail::class);
    }

    // public function coupon()
    // {
    //     return $this->belongsTo(Coupon::class);
    // }

    public function workstate()
    {
        return $this->belongsTo(Workstate::class);
    }

    // public function orderType()
    // {
    //     return $this->belongsTo(OrderType::class);
    // }


    // Has
    // public function orderDelivery()
    // {
    //     return $this->hasOne(OrderDelivery::class);
    // }

    // public function orderService()
    // {
    //     return $this->hasOne(OrderService::class);
    // }

    // public function orderReservation()
    // {
    //     return $this->hasOne(OrderReservation::class);
    // }

    // public function orderDetails()
    // {
    //     return $this->hasMany(OrderDetail::class);
    // }

    // public function orderTables()
    // {
    //     return $this->hasMany(OrderTable::class);
    // }

    // public function payment()
    // {
    //     return $this->hasOne(Payment::class);
    // }

    // public function stockJournals()
    // {
    //     return $this->hasMany(StockJournal::class);
    // }

}
