<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuXRole;
use App\Models\Order;
use App\Models\OrderTable;
use App\Models\User;
use App\Models\Message;
use App\Models\OrderDetail;
use App\Models\UserXRole;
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
             $data = Message::where('outlet_id_to',0)->with('user')->get();
             // Return JSON
             return response()->json($data);
 
         } catch (\Exception $e) {
 
             // Return Exception Message
             return response()->json($e->getMessage(), 500);
 
         }
     }

}