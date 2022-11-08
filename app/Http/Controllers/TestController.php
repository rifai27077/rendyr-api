<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{

    public function index(Request $req)
    {        
        // change order detail coupon amount
        OrderDetail::chunkById(100, function ($orderDetails) {
                foreach ($orderDetails as $orderDetail) {
                    $order = $orderDetail->order;
                    $defaultCouponAmount = $order->coupon_amount;
                    if (($defaultCouponAmount != 0) && (($order->total_amount + $order->tax_amount) != 0)) {
                        $couponPercentage = $defaultCouponAmount / ($order->total_amount + $order->tax_amount);
                        $couponAmount = ($orderDetail->total_amount + $orderDetail->tax_amount - ($orderDetail->promo_amount * $orderDetail->quantity)) * $couponPercentage;
                        $finalAmount = ($orderDetail->total_amount + $orderDetail->tax_amount - $couponAmount - $orderDetail->membership_discount_amount - ($orderDetail->promo_amount * $orderDetail->quantity));
                        DB::table('order_details')
                            ->where('id', $orderDetail->id)
                            ->update([
                                'coupon_amount' => round($couponAmount),
                                'final_amount' => round($finalAmount)
                            ]);
                    }
                }
            });
    }

}
