<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Membership extends Model
{

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'memberships';

    // Mass Assignment
    protected $guarded = [];

    /**
     * Eloquent Relation
     */

    // Belongs
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class);
    }

}
