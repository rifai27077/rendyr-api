<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderDetail extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'order_details';

    // Guarded Column
    protected $guarded = [];

    /**
     * Eloquent Relation
     */

    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function productSoftDelete()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productStatus()
    {
        return $this->belongsTo(ProductStatus::class);
    }

    public function productVariance()
    {
        return $this->belongsTo(ProductVariance::class);
    }

    public function onlineReseller()
    {
        return $this->belongsTo(OnlineReseller::class, 'online_reseller_id');
    }

    public function stockJournal()
    {
        // return $this->hasOne(Price::class)->ofMany([
        //     'published_at' => 'max',
        //     'id' => 'max',
        // ], function ($query) {
        //     $query->where('published_at', '<', now());
        // });
        return $this->hasOne(StockJournal::class, 'reference_id');
    }

    public function orderDetailXProductVariance()
    {
        return $this->hasMany(OrderDetailXProductVariance::class, 'order_detail_id');
    }
}
