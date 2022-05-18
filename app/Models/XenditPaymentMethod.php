<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class XenditPaymentMethod extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'xendit_payment_methods';

    // Mass Assignment
    protected $guarded = [];

    // public function xenditPaymentMethod()
    // {
    //     return $this->ha(Billing::class);
    // }

}
