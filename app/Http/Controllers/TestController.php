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
use Database\Seeders\menuXRoleSeeder;
use Illuminate\Http\Request;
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
         try {
            
      
      

        // its for chart , do not delete it
        // $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
        // ->groupBy('product_id')
        // ->whereYear('created_at',Carbon::now()->format('Y'))
        // ->get();

        // its for expense report
        // $data = CashFlow::all()
        // ->where('outlet_id',1)->whereBetween('created_at',[$dateEnd,$dateStart]);

        // $data = Expense::with('expenseCategory')->where('outlet_id',2)->get();

                // $dateStart =Carbon::now();
                // $dateEnd = Carbon::now()->subDays(7);

                $dateStart = Carbon::parse($req->dateStart)
                 ->startOfDay()        
                 ->toDateTimeString();

                 $dateEnd = Carbon::parse($req->dateEnd)
                 ->endOfDay()
                 ->toDateTimeString();
         
                
                $id = 2;
                $data = CashFlow::with('expenseCategory')->where('outlet_id',$id)->whereBetween('created_at',[$dateEnd,$dateStart])->get();
               

                // $this->expenseGeneral($id,$dateStart,$dateEnd);
               
             // Return JSON
            
            return response()->json($data);
            
            //  return $end;
 
         } catch (\Exception $e) {
 
             // Return Exception Message
             return response()->json($e->getMessage(), 500);
 
         }
     }

}