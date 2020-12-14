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
         try{
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
            $id = 2;

            // sum
            $general = CashFlow::with('expenseCategory')->where('outlet_id',$id)->whereBetween('created_at',[$dateStart,$dateEnd])->sum('amount');

        $material = Po::with('productMaterial','expenseCategory')->where('outlet_id',$id)
        ->whereBetween('po_date',[$dateStart,$dateEnd])->sum('total_amount');

        $payroll = Payroll::with('user','expenseCategory')
        ->where('outlet_id',$id)->sum('amount');

        $expense = Expense::with('expenseCategory')->where('outlet_id',$id) 
        ->whereBetween('created_at',[$dateStart,$dateEnd])->sum('amount');

            $arrAmount['general'] = floatval($general);
            $arrAmount['material'] = floatval($material);
            $arrAmount['payroll'] = floatval($payroll);
            $arrAmount['expense'] = floatval($expense);

            return response()->json($arrAmount);
         } catch (\Exception $e) {
 
             // Return Exception Message
             return response()->json($e->getMessage(), 500);
 
         }
     }

}