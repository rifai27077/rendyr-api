<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipType extends Model
{

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'membership_types';

    // Mass Assignment
    protected $guarded = [];

    /**
     * Eloquent Relation
     */

    // Has
    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

}
