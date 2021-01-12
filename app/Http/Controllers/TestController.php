<?php

namespace App\Http\Controllers;

use App\Mail\TestEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Absence;
use App\Models\User;
use Illuminate\Support\Carbon;

class TestController extends Controller
{

    public function index(Request $req)
    {
        $req->date_type = "days";
        $req->id = 3;
        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "custom"){
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
         
        }

        $absence = Absence::selectRaw('count(*) as presence')
        ->where('user_id', $req->id)
        ->whereBetween('created_at',[$dateStart,$dateEnd])
        ->groupBy('user_id')->get();

        $user = User::selectRaw('name')
        ->where('id',$req->id)
        ->get();

        $data = [];
        array_push($data,$absence,$user);


        return response()->json($data);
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
