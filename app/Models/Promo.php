<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promo extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'promos';

    // Mass Assignment
    protected $guarded = [];

    // belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function promoType()
    {
        return $this->belongsTo(PromoType::class)->withDefault([
            'name' => ''
        ])->withTrashed();
    }

    // has
    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
