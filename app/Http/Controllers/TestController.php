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
            $dateStart = '2020-12-03 00:00:00';
            $dateEnd = '2020-12-19 00:00:00';
            $req->id = 2;

            // $data = OrderDetail::join('products','order_details.product_id','=','products.id')
            // ->join('product_categories','products.product_category_id','=','product_categories.id')
            // ->where('order_details.outlet_id',2)
            // ->groupBy('products.product_category_id')->get();

            // $data = OrderDetail::selectRaw('product_categories.name as category , sum(order_details.total_amount) as amount')
            // ->leftJoin('products','order_details.product_id','=','products.id')
            // ->leftJoin('product_categories','products.product_category_id','=','product_categories.id')
            // ->where('order_details.outlet_id',$req->id)
            // ->whereMonth('order_details.created_at',Carbon::now()->format('m'))
            // ->groupBy('products.product_category_id')
            // ->limit(5)
            // ->orderBy('amount','DESC')
            // ->get();

            $data = OrderDetail::selectRaw('product_categories.name as name , sum(order_details.total_amount) as amount')
            ->leftJoin('products','order_details.product_id','=','products.id')
            ->leftJoin('product_categories','products.product_category_id','=','product_categories.id')
            ->where('order_details.outlet_id',$req->id)
            ->whereMonth('order_details.created_at',Carbon::now()->format('m'))
            ->groupBy('products.product_category_id')
            ->limit(5)
            ->orderBy('amount','DESC')
            ->get();
            
            // return $data;
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
