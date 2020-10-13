<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\OrderDetail;
use App\Models\Outlet;
use App\Models\Workstate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class CashierController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            // 'customer_type_id' => 'required|numeric|exists:App\Models\CustomerType,id',
            'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
            // 'coupon_id' => 'required|numeric|exists:App\Models\Coupon,id',
            'product_id.*' => 'required|numeric|exists:App\Models\Product,id',
            'quantity.*' => 'required|numeric'
        ]);
    }


    // Search Product By Name - Cashier Page
    public function search(Request $req)
    {
        return Product::where('name', 'like', "%$req->search%")->where('is_sales', 1)->where('selling_type_id', 1)->with('productImage', 'productCategory', 'inventory', 'promo')->get();
    }


    // Filter Product By Category - Cashier Page
    public function filterCategory(Request $req)
    {
        if ($req->categoryId !== 'all') {
            return Product::with('productImage', 'productCategory', 'inventory', 'promo')->where('product_category_id', $req->categoryId)->where('is_sales', 1)->where('selling_type_id', 1)->get();
        } else {
            return Product::with('productImage', 'productCategory', 'inventory', 'promo')->where('is_sales', 1)->where('selling_type_id', 1)->get();
        }
    }


    // Get Previously Saved Orders List - Cashier Page
    public function getSavedOrder()
    {
        $data = Order::whereHas('workstate', function(Builder $query) {
            $query->whereId(1);
        })->whereHas('orderDetails.product', function(Builder $query) {
            $query->where('selling_type_id', 1);
        })->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->removeColumn('id')
            ->editColumn('customer_name', function($data) {
                return $data->customer_name . ' - ' . $data->customer->phone;
            })
            ->addColumn('address', function($data) {
                return $data->customer->address;
            })
            ->addColumn('action', function($data) {
                $modal = 'order';
                return view('component.cashier_modal_table_column', compact('data', 'modal'))->render();
            })
            ->editColumn('transaction_date', function($data) {
                return date('d-m-Y H:i:s', strtotime($data->transaction_date));
            })
            ->make(true);
    }


    // Get Previously Saved Order Details
    public function getSavedOrderDetail($order_id)
    {
        return OrderDetail::whereHas('order', function(Builder $query) use($order_id) {
            $query->where('id', $order_id);
        })->with('product.inventory')->get();
    }


    // Store Data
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

            $coupon = Coupon::whereId(1)->first();
            $workstate = Workstate::whereId(1)->first();
            $companyName = Outlet::whereId($req->outlet_id)->first()->company->name;

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->code = Str::random(6);
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->company_name = $companyName;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->is_delivery = 0;
            $order->description = '';
            $order->save();

            // Query Insert Data To `order_details` Table
            foreach($req['request'] as $item) {
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $item['product_id'];
                $orderDetail->product_name = $item['product_name'];
                $orderDetail->quantity = $item['quantity'];
                $orderDetail->amount = $item['product_price'];
                $orderDetail->total_amount = $item['subtotal'];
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


    // Update Previously Saved Order
    public function update(Request $req)
    {

        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $coupon = Coupon::whereId(1)->first();
            $workstate = Workstate::whereId(1)->first();
            $companyName = Outlet::whereId($req->outlet_id)->first()->company->name;

            // Query Update Data To `orders` Table
            $order = Order::findOrFail($req->orderId);
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->company_name = $companyName;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->is_delivery = 0;
            $order->description = '';
            $order->save();

            // Delete Old `order_details` Data
            OrderDetail::where('order_id', $req->orderId)->delete();

            // Query Insert Data To `order_details` Table
            foreach($req['request'] as $item) {
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $item['product_id'];
                $orderDetail->product_name = $item['product_name'];
                $orderDetail->quantity = $item['quantity'];
                $orderDetail->amount = $item['product_price'];
                $orderDetail->total_amount = $item['subtotal'];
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

}
