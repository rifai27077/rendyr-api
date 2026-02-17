<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderDetailXProductVariance extends Model
{
    use HasFactory;

    use SoftDeletes;

    protected $table = 'order_details_x_product_variances';

    protected $guarded = [];

    // Belongto
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
    public function orderDetail()
    {
        return $this->belongsTo(OrderDetail::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function productVariance()
    {
        return $this->belongsTo(ProductVariance::class);
    }

}
