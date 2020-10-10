<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\OrderDetail;
use App\Models\Outlet;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OtherTransactionController extends Controller
{

    // Construktor
    public function __construct()
    {

    }


    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_id' => 'required|numeric|exists:App\Models\Product,id',
            'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
            'coupon_id' => 'required|numeric|exists:App\Models\Coupon,id',
            'quantity' => 'required|numeric',
            'description' => 'nullable'
        ]);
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
            $product = Product::whereId($req->product_id)->first();
            if ($req->quantity > $product->inventory->quantity) {
                return response()->json([
                    'title' => 'error',
                    'message' => 'Jumlah Barang Melebihi Jumlah Stock!',
                ], 406);
            }

            $customer = Customer::whereId($req->customer_id)->first();
            
            $coupon = Coupon::whereId($req->coupon_id)->first();
            $workstate = Workstate::whereId(3)->first();
            $companyName = Outlet::whereId($req->outlet_id)->first()->company->name;

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $customer->customerType->id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $req->coupon_id;
            $order->workstate_id = 3;
            $order->code = Str::random(6);
            $order->company_name = $companyName;
            $order->customer_type_name = $customer->customerType->name;
            $order->customer_name = $customer->name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->is_delivery = 0;
            $order->description = $req->description;
            $order->save();

            // Query Insert Data To `order_details` Table
            $orderDetail = new OrderDetail;
            $orderDetail->outlet_id = $req->outlet_id;
            $orderDetail->order_id = $order->id;
            $orderDetail->product_id = $req->product_id;
            $orderDetail->product_name = $product->name;
            $orderDetail->quantity = $req->quantity;
            $orderDetail->amount = $product->sales_price;
            $orderDetail->total_amount = ($product->sales_price * $req->quantity);
            $orderDetail->description = $req->description;
            $orderDetail->save();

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
