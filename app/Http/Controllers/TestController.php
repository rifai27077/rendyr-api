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
            
            $yesterdayStart = Carbon::now()->subDay()->startOfDay()->format('Y-m-d H:i:s');
            $yesterdayEnd = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');
            $nowStart =  Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $nowEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            $req->outlet_id = 2;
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
}
