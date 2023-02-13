<?php

namespace App\Http\Controllers;


use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Outlet;

class CentralDashboardController extends Controller
{
    public function getOutlets(Request $req)
    {
        try {
            $data = Outlet::where('company_id',$req->company_id)->get();
            
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getOutletFirst(Request $req)
    {
        try {
            $data = Outlet::where('company_id',$req->company_id)->first();
            
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function generalGrouping(Request $req)
    {
        try {

            $yesterdayStart = Carbon::now()->subDay()->startOfDay()->format('Y-m-d H:i:s');
            $yesterdayEnd = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');

            $nowStart =  Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $nowEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT
            (SELECT  
                    SUM(B.final_amount_after_quote)
            FROM `orders` A
            INNER JOIN order_details B ON B.order_id = A.id
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$nowStart' AND '$nowEnd') AS 'penjualan_hari_ini',
            (SELECT 
                    SUM(B.final_amount_after_quote)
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

            $data = OrderDetail::selectRaw('products.name as name, sum(order_details.final_amount_after_quote) as amount')
                ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
                ->where('order_details.outlet_id', $req->id)
                ->whereBetween('order_details.created_at', [Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s'),Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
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

            $data = OrderDetail::selectRaw('product_categories.name as name , sum(order_details.final_amount_after_quote) as amount')
                ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
                ->leftJoin('product_categories', 'products.product_category_id', '=', 'product_categories.id')
                ->where('order_details.outlet_id', $req->id)
                ->whereBetween('order_details.created_at',[Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s'),Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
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

    // average 
    public function avgSelling(Request $req)
    {
        try {
            
            $last = Carbon::now()->startOfMonth()->startOfDay();
            $now = Carbon::tomorrow()->endOfDay();
      
              $date = $last->diffInDays($now);
              $data = Order::selectRaw(' SUM(order_details.final_amount_after_quote) as average')
                  ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                  ->where('orders.workstate_id', 2)
                  ->where('orders.outlet_id', $req->outlet_id)
                  ->whereBetween('transaction_date', [Carbon::now()->startOfMonth()->startOfDay()->format('Y-m-d H:i:s'),Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                  ->get('average');
                  $data['0']['average'] =round($data['0']['average']/$date);

                  return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // daily chart report
    // selling per hour
    public function sellingPerHour(Request $req)
    {
    
        // name = jam
        // amount = penjualan_perjam

        $startDate = Carbon::now()->subDays(29)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        // $last = Carbon::now()->startOfMonth()->startOfDay();
        // $now = Carbon::now()->endOfDay();

        $data = Order::selectRaw('concat(hour(transaction_date),":00") as name, sum(final_amount_after_quote) as amount')
        ->where([['outlet_id',$req->id],['workstate_id',2]])
        ->whereBetween('transaction_date', [$startDate ,$endDate])
        ->groupBy('name')
        ->orderBy('name')
        ->get();
        //   dd($data);

        // $date = $last->diffInDays($now);
        

        // $data = DB::select("SELECT CONCAT(Hour, ':00-', Hour+1, ':00') AS 'name'
        // ,SUM(B.final_amount_after_quote)/28 AS `amount`
        // FROM     orders A
        // INNER JOIN order_details B ON B.order_id = A.id
        // RIGHT JOIN (
        //     SELECT  0 AS Hour
        //        UNION ALL SELECT  1 UNION ALL SELECT  2 UNION ALL SELECT  3
        //        UNION ALL SELECT  4 UNION ALL SELECT  5 UNION ALL SELECT  6
        //        UNION ALL SELECT  7 UNION ALL SELECT  8 UNION ALL SELECT  9
        //        UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
        //        UNION ALL SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15
        //        UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18
        //        UNION ALL SELECT 19 UNION ALL SELECT 20 UNION ALL SELECT 21
        //        UNION ALL SELECT 22 UNION ALL SELECT 23
        // )      AS AllHours ON HOUR(A.transaction_date) = Hour
        // WHERE    
        //   A.workstate_id = 2
        //   AND A.outlet_id = $req->id
        //   AND A.transaction_date BETWEEN '$startDate' AND '$endDate'
        // GROUP BY Hour
        // ORDER BY Hour
    //   ");


      return response()->json($data);
    }

    // order per hour
    public function orderPerHour(Request $req)
    {
        // name = jam
        // amount = order_perjam

        $startDate = Carbon::now()->subDays(29)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');
        // $last = Carbon::now()->startOfMonth()->startOfDay();
        // $now = Carbon::now()->endOfDay();

        // $date = $last->diffInDays($now);

        $data = DB::select("SELECT   CONCAT(Hour, ':00-', Hour+1, ':00') AS 'name'
        ,COUNT(A.id)/28 AS `amount`
        FROM  orders A
        RIGHT JOIN (
                         SELECT  0 AS Hour
               UNION ALL SELECT  1 UNION ALL SELECT  2 UNION ALL SELECT  3
               UNION ALL SELECT  4 UNION ALL SELECT  5 UNION ALL SELECT  6
               UNION ALL SELECT  7 UNION ALL SELECT  8 UNION ALL SELECT  9
               UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
               UNION ALL SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15
               UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18
               UNION ALL SELECT 19 UNION ALL SELECT 20 UNION ALL SELECT 21
               UNION ALL SELECT 22 UNION ALL SELECT 23
        )      AS AllHours ON HOUR(A.transaction_date) = Hour
        WHERE    
          A.workstate_id = 2
          AND A.outlet_id = $req->id
          AND A.transaction_date BETWEEN '$startDate' AND '$endDate'
        GROUP BY Hour
        ORDER BY Hour
      ");

      return response()->json($data);
    }

    // selling per day
    public function sellingPerDay(Request $req)
    {
       $startDate = Carbon::now()->subDays(29)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');
        
        // $last = Carbon::now()->startOfMonth()->startOfDay();
        // $now = Carbon::now()->endOfDay();

        // $date = $last->diffInDays($now);
        // $sum = $date/7;
     
        
        $data = DB::select("SELECT 
            DAYNAME(A.transaction_date)    AS 'name', 
            SUM(B.final_amount_after_quote)/4      AS 'amount'
        FROM orders A
            INNER JOIN order_details B ON B.order_id = A.id
         WHERE
          A.workstate_id = 2
          AND A.outlet_id = $req->id
          AND    A.transaction_date BETWEEN '$startDate' AND '$endDate' OR A.transaction_date IS NULL
        GROUP BY DAYOFWEEK(transaction_date)
        ORDER BY DAYOFWEEK(transaction_date)
      ");

        // if($sum <= 1){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount);
        //     }
        //   }else if($sum <= 2 ){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount/2);
        //     }
        //   }else if($sum <= 3){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount/3);
        //     }
        //   }else if($sum <= 4 || $sum <=5 ){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount/4);
        //     }
        //   }

      return response()->json($data);
    }

     // selling per day
     public function sellingWeek(Request $req)
     {
         // name = hari
         // amount = penjualan_perhari
 
         $startDate = Carbon::now()->subDays(6)->startOfDay()->format('Y-m-d H:i:s');
         $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
 
         $data = DB::select("SELECT 
             DATE(A.transaction_date)       AS 'name', 
             SUM(B.final_amount_after_quote)            AS 'amount'
         FROM orders A
             INNER JOIN order_details B ON B.order_id = A.id
          WHERE
           A.workstate_id = 2
           AND A.outlet_id = $req->id
           AND    A.transaction_date BETWEEN '$startDate' AND '$endDate' OR A.transaction_date IS NULL
         GROUP BY DATE(transaction_date)
         ORDER BY DATE(transaction_date)
       ");
 
       return response()->json($data);
     }

    // order per day
    public function orderPerDay(Request $req)
    {
        // name = hari
        // amount = order_perhari

        $startDate = Carbon::now()->subDays(29)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');
        
        // $last = Carbon::now()->startOfMonth()->startOfDay();
        // $now = Carbon::now()->endOfDay();

        // $date = $last->diffInDays($now);
        // $sum = $date/7;
     
        
        $data = DB::select("SELECT 
        DAYNAME(A.transaction_date)            AS 'name', 
        Count(A.id)/4                  AS 'amount'
      FROM orders A
      WHERE
          A.workstate_id = 2
          AND A.outlet_id = $req->id
          AND    A.transaction_date BETWEEN '$startDate' AND '$endDate' OR A.transaction_date IS NULL
      GROUP BY DAYOFWEEK(transaction_date)
      ORDER BY DAYOFWEEK(transaction_date)
      ");

    
        // if($sum <= 1){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount);
        //     }
        //   }else if($sum <= 2 ){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount/2);
        //     }
        //   }else if($sum <= 3){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount/3);
        //     }
        //   }else if($sum <= 4 || $sum <=5 ){
        //     if($data != null){
        //       $data['0']->amount = round($data['0']->amount/4);
        //     }
        //   }

      return response()->json($data);
    }
}
