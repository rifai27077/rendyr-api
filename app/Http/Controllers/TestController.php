<?php

namespace App\Http\Controllers;

use App\Mail\TestEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Absence;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\CashFlow;
use App\Models\Po;
use Illuminate\Support\Facades\DB;
use App\Helpers\ExpenseReportHelper;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Message;
use SebastianBergmann\Environment\Console;

class TestController extends Controller
{
  public function index(Request $req)
  {
   

                // $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                // $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                // $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
                // $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
                // $data = Order::selectRaw('
                // orders.transaction_date     as created_at, 
                // order_details.product_name  as product_name,
                // product_categories.name     as product_category_name,
                // products.sales_price        as sales_price,
                
                // order_details.quantity as quantity')
                // ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                // ->Join('products', 'products.id', '=', 'order_details.product_id')
                // ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                // ->join('product_x_product_material','product_x_product_material.product_id','=','products.id')
                // ->where('orders.workstate_id', 2)
                // ->where('orders.outlet_id', 2)
                // ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                // ->get();

               
                // $data = OrderDetail::whereBetween('created_at', [$dateStart,$dateEnd])->where('outlet_id', 2)
                //     ->sum("total_amount");

                    // $data = Order::selectRaw('
                    //   sum(order_details.total_amount) as final')
                    // ->join('order_details','order_details.order_id','=','orders.id')
                    // ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
                    // ->where('orders.workstate_id',2)
                    // ->where('order_details.outlet_id',2)
                    // ->get();

                  //   $data = Order::selectRaw('
                  //   sum(order_details.total_amount) as total_amount')
                  // ->join('order_details','order_details.order_id','=','orders.id')
                  // ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
                  // ->where('orders.workstate_id',2)
                  // ->where('order_details.outlet_id',2)
                  // ->get();

                  // SELECT 
                  //     o.product_name,pc.name as kategori, 
                  //     po.unit_price as harga_beli, 
                  //     p.sales_price as harga_jual, 
                  //     SUM(o.quantity) as terjual, 
                  //     (po.unit_price*SUM(o.quantity)) as modal,
                  //     (p.sales_price*SUM(o.quantity)) as omset, 
                  //     (p.sales_price*SUM(o.quantity))-(po.unit_price*SUM(o.quantity)) as laba,
                  //     s.name as supplier

                  // FROM order_details as o
                  // LEFT JOIN products as p ON o.product_id = p.id
                  // LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  // LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
                  // LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
                  // LEFT JOIN suppliers as s ON s.id = po.supplier_id 
                  // WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->id
                  // GROUP BY o.product_id

                  // $data = DB::select("SELECT 
                   
                  //   (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba
                    

                  // FROM order_details as o
                  // LEFT JOIN products as p ON o.product_id = p.id
                  // LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  // LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
                  // LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
                  // LEFT JOIN suppliers as s ON s.id = po.supplier_id 
                  // WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = 2
                  // ");

                  // $data = Order::selectRaw('
                  //   order_details.product_name     as name,
                  //   order_details.quantity         as quantity,
                  //   order_details.total_amount     as amount')
                  //   ->join('order_details','order_details.order_id','=','orders.id')
                  //   ->join('payments','payments.order_id','=','orders.id')
                  //   ->where('payments.payment_method_id',$req->id)
                  //   ->get();

                  
      //   $startDate = Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s');
      //   $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        
      //   $last = Carbon::now()->startOfMonth()->startOfDay();
      //   $now = Carbon::now()->endOfDay();

      //   $date = $last->diffInDays($now);
      //   $sum = $date/7;
     
        
      //   $data = DB::select("SELECT 
      //   DAYNAME(A.transaction_date)            AS 'name', 
      //   Count(A.id)                  AS 'amount'
      // FROM orders A
      // WHERE
      //     A.workstate_id = 2
      //     AND A.outlet_id = 2
      //     AND    A.transaction_date BETWEEN '$startDate' AND '$endDate' OR A.transaction_date IS NULL
      // GROUP BY DAYOFWEEK(transaction_date)
      // ORDER BY DAYOFWEEK(transaction_date)
      // ");

    
      //   if($sum <= 1 ){
      //       $data['0']->amount = round($data['0']->amount);
      //     }else if($sum <= 2 ){
      //       $data['0']->amount = round($data['0']->amount/2);
      //     }else if($sum <= 3){
      //       $data['0']->amount = round($data['0']->amount/3);
      //     }else if($sum <= 4 || $sum <=5 ){
      //       $data['0']->amount = round($data['0']->amount/4);
      //     }

      $yesterdayStart = Carbon::now()->subDay()->startOfDay()->format('Y-m-d H:i:s');
            $yesterdayEnd = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');

            $nowStart =  Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $nowEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data1 = DB::select("SELECT
            (SELECT  
                    SUM(B.total_amount)
            FROM `orders` A
            INNER JOIN order_details B ON B.order_id = A.id
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = 2
                AND transaction_date BETWEEN '$nowStart' AND '$nowEnd') AS 'penjualan_hari_ini',
            (SELECT 
                    SUM(B.total_amount)
            FROM `orders` A
            INNER JOIN order_details B ON B.order_id = A.id
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = 2
                AND transaction_date BETWEEN '$yesterdayStart' AND '$yesterdayEnd') AS 'penjualan_kemarin',
            (SELECT 
                COUNT(A.id)
            FROM `orders` A
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = 2
                AND transaction_date BETWEEN '$nowStart' AND '$nowEnd') AS 'transaksi_hari_ini',
            (SELECT 
                COUNT(A.id)
            FROM `orders` A
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = 2
                AND transaction_date BETWEEN '$yesterdayStart' AND '$yesterdayEnd') AS 'transaksi_kemarin'
            ");


            $last = Carbon::now()->startOfMonth();
            $now = Carbon::tomorrow();
      
              $date = $last->diffInDays($now);
              // dd("date",$date);
              $data = Order::selectRaw(' SUM(order_details.total_amount) as average')
                  ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                  ->where('orders.workstate_id', 2)
                  ->where('orders.outlet_id', 2)
                  ->whereBetween('transaction_date', [Carbon::now()->startOfMonth()->startOfDay()->format('Y-m-d H:i:s'),Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                  ->get('average');
                  // var_dump(round($data['0']['average']/$date));
                  // dd($data);
                  $data['0']['average'] =round($data['0']['average']/$date);
                  return response()->json($data1);
      // return response()->json($data);
  }

  // $material = Po::selectRaw('expense_categories.name as name,sum(po.total_amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'po.expense_category_id')->where('outlet_id', $id)
  //     ->whereBetween('po_date', [$dateStart, $dateEnd])->get();

  // $payroll = Payroll::selectRaw('expense_categories.name as name,sum(payrolls.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'payrolls.expense_category_id')
  //     ->where('outlet_id', $id)
  //     ->whereBetween('payrolls.created_at', [$dateStart, $dateEnd])->get();

  // $expense = Expense::selectRaw('expense_categories.name as name,sum(expenses.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
  //     ->where('outlet_id', $id)
  //     ->whereBetween('expenses.created_at', [$dateStart, $dateEnd])->get();

  // $arr = json_encode(
  //     array_merge(
  //         json_decode($general, true),
  //         json_decode($material, true),
  //         json_decode($payroll, true),
  //         json_decode($expense, true),
  //     )
  // );

  // return response($arr);
  //         $startDate = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
  //     $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

  //     $data  = DB::select("SELECT   CONCAT(Hour, ':00-', Hour+1, ':00') AS 'name'
  //     ,SUM(B.total_amount) AS `amount`
  //     FROM     orders A
  //     INNER JOIN order_details B ON B.order_id = A.id
  //     RIGHT JOIN (
  //         SELECT  0 AS Hour
  //            UNION ALL SELECT  1 UNION ALL SELECT  2 UNION ALL SELECT  3
  //            UNION ALL SELECT  4 UNION ALL SELECT  5 UNION ALL SELECT  6
  //            UNION ALL SELECT  7 UNION ALL SELECT  8 UNION ALL SELECT  9
  //            UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
  //            UNION ALL SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15
  //            UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18
  //            UNION ALL SELECT 19 UNION ALL SELECT 20 UNION ALL SELECT 21
  //            UNION ALL SELECT 22 UNION ALL SELECT 23
  //     )      AS AllHours ON HOUR(A.transaction_date) = Hour
  //     WHERE    
  //       A.workstate_id = 2
  //       AND A.outlet_id = 2
  //       AND    A.transaction_date BETWEEN '$startDate' AND '$endDate'
  //     GROUP BY Hour
  //     ORDER BY Hour
  //   ");

  //   return response()->json($data);


  // } catch (\Exception $e) {

  //     // Return Exception Message
  //     return response()->json($e->getMessage(), 500);
  // }
  // }
}
