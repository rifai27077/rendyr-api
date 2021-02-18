<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Promo;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Carbon;


class trysort extends Controller
{



    // Get All Data
    public function index(Request $req)
    {
        try {

            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at, 
                orders.order_type_name      as order_type_name,
                orders.id                   as order_id,
                orders.customer_name        as name,
                order_details.quantity      as quantity,
                product_categories.name     as product_category_name,
                sum(order_details.total_amount) as total_amount')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.id')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order_id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    

}
