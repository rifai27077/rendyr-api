<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Coupon;
use App\Models\PaymentMethod;
use App\Models\Workstate;
use Illuminate\Http\Request;
use App\Helpers\CashierHelper;
use Illuminate\Support\Str;

class OtherTransactionController extends Controller
{

    public function store(Request $req)
    {

        // Berhasil
        try {
        
            $coupon = Coupon::whereId(1)->first();
            $paymentMethod = PaymentMethod::whereid(1)->first();
            $workstate = Workstate::whereId(2)->first();

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $req->coupon_id;
            $order->workstate_id = $workstate->id;
            $order->code = Str::random(6);
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->transaction_date = date('Y-m-d H:i:s');
            $order->save();

            
            // Query Insert Data To `order_details` Table
            CashierHelper::storeOrderDetails($req, $order, true);
            
            // Query Insert Data To `payments` Table
            CashierHelper::storePayment($req, $order, $coupon, $paymentMethod);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Transaksi Berhasil',
                'outletName' => $order->outlet->name,
                'outletAddress' => $order->outlet->address,
                'structDate' => date('d-m-Y H:i', strtotime($order->payment->created_at)),
                'structNumber' => $order->payment->payment_code,
                'changeAmount' => $order->payment->change_amount,
                'paymentAmount' => $order->payment->payment_amount,
                'voucherName' => $order->coupon_name,
                'paymentMethodName' => $order->payment->payment_method_name,
                'totalAfterDiscount' => ($order->payment->total_amount - $order->payment->coupon_amount)
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
