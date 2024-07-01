<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Po extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'po';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */

    // Belongs
    public function supplier()
    {
        return $this->belongsTo(Supplier::class)->withTrashed();
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function productMaterial()
    {
        return $this->belongsTo(ProductMaterial::class)->withTrashed();
    }

    public function expenseCategory()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    // Has
    public function stockJournals()
    {
        return $this->hasMany(StockJournal::class);
    }

}
