<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'orders';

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

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function customerType()
    {
        return $this->belongsTo(CustomerType::class);
    }

    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class)->withTrashed();
        // return $this->belongsTo(Customer::class)
        //     ->withTrashed()
        //     ->withDefault();
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function workstate()
    {
        return $this->belongsTo(Workstate::class);
    }

    public function orderType()
    {
        return $this->belongsTo(OrderType::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }



    // Has
    public function orderDelivery()
    {
        return $this->hasOne(OrderDelivery::class);
    }

    public function orderService()
    {
        return $this->hasOne(OrderService::class);
    }

    public function orderReservation()
    {
        return $this->hasOne(OrderReservation::class);
    }

    public function orderPickup()
    {
        return $this->hasOne(PickupOrder::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function orderTables()
    {
        return $this->hasMany(OrderTable::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function stockJournals()
    {
        return $this->hasMany(StockJournal::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function orderDetailsId()
    {
        return $this->orderDetails()->select(['id']);
    }

}
