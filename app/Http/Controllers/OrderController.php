<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\OrderDetail;
use App\Models\Outlet;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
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
            'customer_type_id' => 'required|numeric|exists:App\Models\CustomerType,id',
            'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
            'coupon_id' => 'required|numeric|exists:App\Models\Coupon,id',

            'product_id.*' => 'required|numeric|exists:App\Models\Product,id',
            'quantity.*' => 'required|numeric'
        ]);
    }


    // Get All Data
    public function index()
    {
        try {

            // Query Data
            $data = Order::all();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                $url = 'order';
                return view('component.action_column', compact('data', 'url'))->render();
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Store Data
    public function store(Request $req)
    {
        date_default_timezone_set('Asia/Jakarta');

        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // foreach($req->order_detail as $item) { //foreach element in $arr

            //     $uses = $item;
            // };

            // // Return Success Message
            // return response()->json(
            //      $req->order_detail[1]
            // );

            $customer = Customer::whereId($req->customer_id)->first();
                 
            $coupon = Coupon::whereId($req->coupon_id)->first();
            $workstate = Workstate::whereId(3)->first();
            $companyName = Outlet::whereId($req->outlet_id)->first()->company->name;

            // Check Null Value
            if($req->description == null)
            {
                $req->description = '';
            }

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $customer->customerType->id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $req->coupon_id;
            $order->workstate_id = 3;
            $order->code = Str::random(6);
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->company_name = $companyName;
            $order->customer_type_name = $customer->customerType->name;
            $order->customer_name = $customer->name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->is_delivery = 0;
            $order->description = $req->description;
            $order->save();

            // Query Insert Data To `order_details` Table
            foreach($req->order_detail as $item) { //foreach element in $arr

                // Check Null Value
                // if($item['description'] == null)
                // {
                //     $item['description'].value = 'X';
                // }

                $product = Product::whereId($item['product_id'])->first();

                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $item['product_id'];
                $orderDetail->product_name = $product->name;
                $orderDetail->quantity = $item['quantity'];
                $orderDetail->amount = $product->sales_price;
                $orderDetail->total_amount = ($product->sales_price * $item['quantity']);
                $orderDetail->description = 'X'; // $item->description;
                $orderDetail->save();
            }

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


    // Get Order Listing Page
    public function getOrderListingPage(Request $req, $id)
    {
        $data = Product::whereId($id)->first();
        return view('component.cashier_order_listing', compact('data'));
    }

}
