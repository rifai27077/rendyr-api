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
use Carbon\Carbon;
use Database\Seeders\menuXRoleSeeder;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

     //Master
     public function index(Request $req)
     {
         try {
            
        $dateStart =Carbon::now();
        $dateEnd =  Carbon::now()->subDays(7);

        // $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')->groupBy('product_name')->get();
        $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
        ->groupBy('product_id')
        ->whereYear('created_at',Carbon::now()->format('Y'))
        ->get();

             // Return JSON
            
            
             return response()->json($data);
            //  return $end;
 
         } catch (\Exception $e) {
 
             // Return Exception Message
             return response()->json($e->getMessage(), 500);
 
         }
     }

}