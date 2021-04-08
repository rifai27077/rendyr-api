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
use App\Models\ProductVariance;
use SebastianBergmann\Environment\Console;
use Yajra\DataTables\DataTables;

class TestController extends Controller
{

    public function index()
    {
        try {

            // $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            //     $dateEnd = Carbon::now()->endOfMonth()->format('Y-m-d H:i:s');

               
            // $dateStart = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');
            // $dateEnd = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');

            // dd($dateStart,$dateEnd);
            // return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
}
