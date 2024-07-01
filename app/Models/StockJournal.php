<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockJournal extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'stock_journals';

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

    public function productMaterial()
    {
        return $this->belongsTo(ProductMaterial::class)->withTrashed();
    }

    public function saleOrder()
    {
        return $this->belongsTo(SaleOrder::class, 'reference_id')->withTrashed();
    }

    public function po()
    {
        return $this->belongsTo(Po::class, 'reference_id')->withTrashed();
    }

    public function orderDetail()
    {
        return $this->belongsTo(OrderDetail::class, 'order_detail_id');        
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'reference_id');
    }

}
