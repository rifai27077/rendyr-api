<?php

namespace App\Http\Controllers;


use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Order;

class DashboardController extends Controller
{
    public function generalGrouping(Request $req)
    {
        try {

            $yesterdayStart = Carbon::now()->subDay()->startOfDay()->format('Y-m-d H:i:s');
            $yesterdayEnd = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');
            
            $nowStart =  Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $nowEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT
            (SELECT  
                    SUM(B.total_amount)
            FROM `orders` A
            INNER JOIN order_details B ON B.order_id = A.id
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$nowStart' AND '$nowEnd') AS 'penjualan_hari_ini',
            (SELECT 
                    SUM(B.total_amount)
            FROM `orders` A
            INNER JOIN order_details B ON B.order_id = A.id
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$yesterdayStart' AND '$yesterdayEnd') AS 'penjualan_kemarin',
            (SELECT 
                COUNT(A.id)
            FROM `orders` A
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$nowStart' AND '$nowEnd') AS 'transaksi_hari_ini',
            (SELECT 
                COUNT(A.id)
            FROM `orders` A
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$yesterdayStart' AND '$yesterdayEnd') AS 'transaksi_kemarin'
            ");

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Chart product 
    public function productGrouping(Request $req)
    {

        try {

            $data = OrderDetail::selectRaw('products.name as name, sum(order_details.total_amount) as amount')
                ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
                ->where('order_details.outlet_id', $req->id)
                ->whereMonth('order_details.created_at', Carbon::now()->format('m'))
                ->groupBy('products.id')
                ->limit(5)
                ->orderBy('amount', 'DESC')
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

            $data = OrderDetail::selectRaw('product_categories.name as name , sum(order_details.total_amount) as amount')
                ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
                ->leftJoin('product_categories', 'products.product_category_id', '=', 'product_categories.id')
                ->where('order_details.outlet_id', $req->id)
                ->whereMonth('order_details.created_at', Carbon::now()->format('m'))
                ->groupBy('products.product_category_id')
                ->limit(5)
                ->orderBy('amount', 'DESC')
                ->get();

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function avgSelling(Request $req)
    {
        try{

            $data = Order::selectRaw(' AVG(order_details.total_amount) as average')
            ->join('order_details','order_details.order_id','=','orders.id')
            ->where('orders.workstate_id',2)
            ->where('orders.outlet_id',$req->outlet_id)
            ->whereMonth('transaction_date', Carbon::now()->format('m'))->get();

            return response()->json($data,200);

        }catch(\Exception $e){
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
