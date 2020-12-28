<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\OrderDetail;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OtherTransactionController extends Controller
{
    
    // Validation
    // public function validation($req)
    // {
    //     $rules = [
    //         'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
    //         'product_id' => 'required',
    //         'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
    //         'coupon_id' => 'required|numeric|exists:App\Models\Coupon,id',
    //         'quantity' => 'required|numeric',
    //     ];
    //     if (is_array($req->product_id)) {
    //         $rules['product_id'] = 'required|array';
    //         $rules['product_id.*'] = 'required|exists:App\Models\Product,id';
    //     }
    //     return Validator::make($req->all(), $rules);
    // }


    public function store(Request $req)
    {
        // Validasi Data
        // $validator = $this->validation($req);

        // // Gagal
        // if ($validator->fails()) {
        //     return response()->json($validator->errors(), 422);
        // }

        // Berhasil
        try {
        
            $coupon = Coupon::whereId(1)->first();
            $workstate = Workstate::whereId(2)->first();

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = 3;
            $order->code = Str::random(6);
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->transaction_date = date('Y-m-d H:i:s');
            $order->save();

            // Query Insert Data To `order_details` Table
            foreach ($req['request'] as $request) {
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $request['product_id'];
                $orderDetail->product_name = $request['product_name'];
                $orderDetail->quantity = $request['quantity'];
                $orderDetail->amount = $request['product_price'];
                $orderDetail->total_amount = $request['subtotal'];
                $orderDetail->save();
            }

            // Query Insert Data To `payments` Table
            $payment = new Payment;
            $payment->outlet_id = $req->outlet_id;
            $payment->order_id = $order->id;
            $payment->payment_method_id = 1;
            $payment->customer_id = $req->customer_id;
            $payment->coupon_id = 1;
            $payment->payment_code = Str::random(6);
            $payment->payment_method_name = 'Cash';
            $payment->customer_name = $req->customer_name;
            $payment->total_amount = $req->total;
            $payment->coupon_amount = 0;
            $payment->final_amount = ($payment->total_amount - $payment->coupon_amount);
            $payment->payment_amount = $req->cash_payment_amount;
            $payment->change_amount = $req->change_amount;
            $payment->save();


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
