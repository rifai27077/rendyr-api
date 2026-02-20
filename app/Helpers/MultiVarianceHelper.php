<?php

namespace App\Helpers;

use App\Models\OrderDetailXProductVariance;
use Illuminate\Support\Facades\Auth;

class MultiVarianceHelper
{

    public static function insertOrderDetailXProductVariance($req)
    {
        $orderDetailXProductVariance = new OrderDetailXProductVariance();
        $orderDetailXProductVariance->outlet_id = $req->has('outlet_id') ? $req->outlet_id : Auth::user()->outlet_id;
        $orderDetailXProductVariance->order_detail_id = $req->order_detail_id;
        $orderDetailXProductVariance->product_id = $req->product_id;
        $orderDetailXProductVariance->product_variance_id = $req->product_variance_id;
        $orderDetailXProductVariance->additional_price = $req->additional_price;
        $orderDetailXProductVariance->save();

        return $orderDetailXProductVariance;
    }

    public static function insertOrderDetailXProductVarianceMultiple($data)
    {
        $orderDetailXProductVariance = OrderDetailXProductVariance::insert($data);

        return $orderDetailXProductVariance;
    }
}
