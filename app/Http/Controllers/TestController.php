<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Menu;
use App\Models\MenuXRole;
use App\Models\Order;
use App\Models\OrderTable;
use App\Models\User;
use App\Models\Message;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\UserXRole;
use App\Models\Po;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\CashFlow;
use Carbon\Carbon;
use App\Models\Inventory;
use Database\Seeders\menuXRoleSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    //Master

    //  public function expenseGeneral($id,$dateStart,$dateEnd,$type){
    //     if($type == "thismonth"){
    //         $data = CashFlow::where('outlet_id',$id)->whereMonth('created_at',$dateStart)->whereYear('created_at',$dateEnd)->get();
    //     }else if($type == "year"){
    //         $data = CashFlow::where('outlet_id',$id)->whereYear('created_at',$dateStart)->get();
    //     }else if($type == "lastmonth"){
    //         $data = CashFlow::where('outlet_id',$id)->whereMonth('created_at',$dateStart)->whereYear('created_at',$dateEnd)->get();
    //     }else{
    //         $data = CashFlow::where('outlet_id',$id)->whereBetween('created_at',[$dateEnd,$dateStart])->get();
    //     }

    //     return $data;

    // }
    public function expenseGeneral($id, $dateStart, $dateEnd, $type)
    {

        if ($type == "thisMonth") {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else if ($type == "year") {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereYear('created_at', $dateStart)->get();
        } else if ($type == "lastMonth") {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereBetween('created_at', [$dateStart, $dateEnd])->get();
        }

        // Return Response JSON
        return $data;
    }
    public function index(Request $req)
    {
        //  try{
        //     $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
        //     $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        //     $id = 2;

        //     $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
        //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
        //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
        //     ->where('order_details.outlet_id',$id)
        //     ->groupBy(DB::raw('date(order_details.updated_at)'))
        //     ->orderBy('order_details.updated_at', 'ASC')
        //     ->get();

        //     return response($data);

        try {
            
            
            // $dateStart = Carbon::now()->subMonth()->firstOfMonth()->format('Y-m-d H:i:s');
            // $dateEnd =  Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d H:i:s');
            // var_dump($dateStart);
            // var_dump($dateEnd);die;
            // $id = 2;

            // // sum
            // $general = CashFlow::selectRaw('expense_categories.name as name,sum(cash_flows.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'cash_flows.expense_category_id')
            //     ->where('outlet_id', $id)->whereBetween('cash_flows.created_at', [$dateStart, $dateEnd])->get();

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
            $startDate = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        $data  = DB::select("SELECT   CONCAT(Hour, ':00-', Hour+1, ':00') AS 'name'
        ,SUM(B.total_amount) AS `amount`
        FROM     orders A
        INNER JOIN order_details B ON B.order_id = A.id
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
          AND A.outlet_id = $req->outlet_id
          AND    A.transaction_date BETWEEN '$startDate' AND '$endDate'
        GROUP BY Hour
        ORDER BY Hour
      ");

      return response()->json($data);
            
               
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
