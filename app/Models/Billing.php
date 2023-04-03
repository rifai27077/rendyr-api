<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Billing extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'billings';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Belongs
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function referalOwnerCompany()
    {
        return $this->belongsTo(Company::class, 'referal_owner_company_id');
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function subscriptionPackage()
    {
        return $this->belongsTo(SubscriptionPackage::class);
    }

    public function workstate()
    {
        return $this->belongsTo(Workstate::class);
    }

    public function xenditPaymentMethod()
    {
        return $this->belongsTo(XenditPaymentMethod::class, 'payment_bank', 'code');
    }

    public function billings()
    {
        return $this->hasMany(Billing::class, 'outlet_id');
    }
}
