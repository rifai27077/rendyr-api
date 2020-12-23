<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\OrderDetail;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OtherTransactionController extends Controller
{
    
    // Validation
    public function validation($req)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_id' => 'required',
            'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
            'coupon_id' => 'required|numeric|exists:App\Models\Coupon,id',
            'quantity' => 'required|numeric',
        ];
        if (is_array($req->product_id)) {
            $rules['product_id'] = 'required|array';
            $rules['product_id.*'] = 'required|exists:App\Models\Product,id';
        }
        return Validator::make($req->all(), $rules);
    }


    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {
            
            // Check Stock
            $customer = Customer::whereId($req->customer_id)->first();
            $coupon = Coupon::whereId($req->coupon_id)->first();
            $workstate = Workstate::whereId(2)->first();

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $customer->customerType->id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $req->coupon_id;
            $order->workstate_id = 3;
            $order->code = Str::random(6);
            $order->customer_type_name = $customer->customerType->name;
            $order->customer_name = $customer->name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->transaction_date = date('Y-m-d H:i:s');
            $order->save();

            // Query Insert Data To `order_details` Table
            $totalAmount = 0;
            if (is_array($req->product_id)) {
                foreach ($req->product_id as $product_id) {
                    $product = Product::whereId($product_id)->first();
                    $orderDetail = new OrderDetail;
                    $orderDetail->outlet_id = $req->outlet_id;
                    $orderDetail->order_id = $order->id;
                    $orderDetail->product_name = $product->name;
                    $orderDetail->quantity = $req->quantity;
                    $orderDetail->amount = $product->sales_price;
                    $orderDetail->total_amount = ($product->sales_price * $req->quantity);
                    $orderDetail->product_id = $product_id;
                    $orderDetail->save();
                    $totalAmount += $orderDetail->total_amount;
                }
            } else {
                $product = Product::whereId($req->product_id)->first();
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_name = $product->name;
                $orderDetail->quantity = $req->quantity;
                $orderDetail->amount = $product->sales_price;
                $orderDetail->total_amount = ($product->sales_price * $req->quantity);
                $orderDetail->product_id = $req->product_id;
                $orderDetail->save();
                $totalAmount = $orderDetail->total_amount;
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
            $payment->customer_name = $customer->name;
            $payment->total_amount = $totalAmount;
            $payment->coupon_amount = 0;
            $payment->final_amount = ($payment->total_amount - $payment->coupon_amount);
            $payment->payment_amount = $payment->total_amount;
            $payment->change_amount = 0;
            $payment->save();


            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $order->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
