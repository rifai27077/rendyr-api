<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'companies';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */
    public function outlet()
    {
        return $this->hasOne(Outlet::class);
    }

    public function outlets()
    {
        return $this->hasMany(Outlet::class);
    }

    public function billings()
    {
        return $this->hasMany(Billing::class);
    }

    public function firstOutlet()
    {
        return $this->hasMany(Outlet::class)->orderBy('created_at', 'ASC')->first();
    }

    public function totalFee()
    {
        return $this->hasMany(CompanyReferal::class)->orderBy('id', 'DESC');
    }

    public function companyReferal()
    {
        return $this->hasMany(CompanyReferal::class)->orderBy('id', 'DESC');
    }

    public function activationCode()
    {
        return $this->hasOne(EmailActivationCode::class);
    }

    public function getOutletCount()
    {
        return $this->outlets->count();
    }
}
