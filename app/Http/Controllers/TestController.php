<?php

namespace App\Http\Controllers;

use App\Mail\TestEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Absence;
use App\Models\User;
use Illuminate\Support\Carbon;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\CashFlow;
use App\Models\Po;
use Illuminate\Support\Facades\DB;
use App\Helpers\ExpenseReportHelper;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Message;
use SebastianBergmann\Environment\Console;

class TestController extends Controller
{

    public function index()
    {
        try {

            // Return JSON
            $data = OrderDetail::where('order_details.outlet_id', 2)->where('product_status_id','!=',3)->join('products','products.id','=','order_details.product_id')->where('products.room_type',2)->orderBy('order_id', 'DESC')->get();
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
}
