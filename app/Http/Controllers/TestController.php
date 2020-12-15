<?php

namespace App\Http\Controllers;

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

        try{
            $dateStart =  $req->start;
            $dateEnd = $req->end;
               
            // dd($dateStart);
            // $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");
            
            // return DataTables::of($data)
            //          ->addIndexColumn()
            //          ->editColumn('date', function($data) {
            //              dd(strtotime($data->updated_at));
            //              return date('d-m-Y',strtotime($data->updated_at));
            //          })
            //          ->addColumn('id', function($data) {
            //              return $data->id;
            //          })
            //          ->addColumn('name', function($data) {
            //              return $data->name;
            //          })
            //          ->addColumn('quantity', function($data) {
            //              return $data->quantity;
            //          })
            //          ->addColumn('unit_price', function($data) {
            //              return $data->unit_price;
            //          })
            //          ->make(true);
                     
            // $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");

            $data = Inventory::selectRaw('product_materials.id, product_materials.name ,inventories.unit_price, inventories.quantity, inventories.updated_at')
            ->leftJoin('product_materials','product_materials.id','=','inventories.product_material_id')
            ->where('inventories.outlet_id',$req->id)
            ->whereBetween('inventories.updated_at',[$dateStart,$dateEnd])
            ->get();
            // return $data;
            return $data;
         } catch (\Exception $e) {
 
             // Return Exception Message
             return response()->json($e->getMessage(), 500);
 
         }
     }

}