<?php

namespace App\Http\Controllers;


use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function sellingGrouping(Request $req)
    {
        try {

            $data = OrderDetail::selectRaw('sum(order_details.total_amount) as amount, avg(order_details.total_amount)')
            ->where('order_details.outlet_id',$req->id)
            ->whereDay('order_details.created_at',Carbon::now()->format('d'))
            ->get();
            
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }  
    }

    // public function orderGrouping(Request $req)
    // {
    //     try {

    //         $data = OrderDetail::selectRaw('count(order_details) as amountCaunt, avg(order_details.total_amount)')
    //         ->where('order_details.outlet_id',$req->id)
    //         ->whereDay('order_details.created_at',Carbon::now()->format('d'))
    //         ->get();
            
    //         return response()->json($data);
    //     } catch (\Exception $e) {

    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);
    //     }  
    // }

    // Chart product 
    public function productGrouping(Request $req)
    {

        try {

            $data = OrderDetail::selectRaw('products.name as product , sum(order_details.total_amount) as amount')
            ->leftJoin('products','order_details.product_id','=','products.id')
            ->where('order_details.outlet_id',$req->id)
            ->whereMonth('order_details.created_at',Carbon::now()->format('m'))
            ->groupBy('products.id')
            ->limit(5)
            ->orderBy('amount','DESC')
            ->get();
            
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Chart Category
    public function categoryGrouping(Request $req)
    {

        try {

            $data = OrderDetail::selectRaw('product_categories.name as category , sum(order_details.total_amount) as amount')
            ->leftJoin('products','order_details.product_id','=','products.id')
            ->leftJoin('product_categories','products.product_category_id','=','product_categories.id')
            ->where('order_details.outlet_id',$req->id)
            ->whereMonth('order_details.created_at',Carbon::now()->format('m'))
            ->groupBy('products.product_category_id')
            ->limit(5)
            ->orderBy('amount','DESC')
            ->get();
            
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
