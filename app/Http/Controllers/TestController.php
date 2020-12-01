<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuXRole;
use App\Models\Order;
use App\Models\OrderTable;
use App\Models\User;
use App\Models\Message;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Database\Seeders\menuXRoleSeeder;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class TestController extends Controller
{

     //Master
     public function index(Request $req)
     {
         try {
             // Query Data

            //if 7 day
            if($req->date_type == "days"){
                $data = OrderDetail::whereRaw('date(created_at)',Carbon::now()->subDays(7))->sum("total_amount");
            }
            // if this month
            else if($req->date_type == "this month"){
                $data = OrderDetail::whereMonth('created_at',Carbon::now()->format('m'))->sum("total_amount");
            }
            // if last month
            else if ($req->date_type == "last month"){
                $data = OrderDetail::whereMonth('created_at',Carbon::now()->subMonth()->format('m'))->sum("total_amount");
            }
            // if this year
            else if($req->date_type == "this year"){
                $data = OrderDetail::whereMonth('created_at',Carbon::now()->format('Y'))->sum("total_amount");
            }
            //if last year
            else if ($req->date_type == "last year"){
                $data = OrderDetail::whereMonth('created_at',Carbon::now()->subMonth()->format('Y'))->sum("total_amount");
            }else{
                $data = OrderDetail::whereBetween('created_at',[$req->from,$req->to])->sum("total_amount");
            }

 
             // Return JSON
             return response()->json($data);
 
         } catch (\Exception $e) {
 
             // Return Exception Message
             return response()->json($e->getMessage(), 500);
 
         }
     }

}