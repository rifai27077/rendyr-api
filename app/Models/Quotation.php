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

    public function workstate()
    {
        return $this->belongsTo(Workstate::class);
    }

    public function orderType()
    {
        return $this->belongsTo(OrderType::class);
    }

    // Has
    public function quotationDetails()
    {
        return $this->hasMany(QuotationDetail::class);
    }

}
