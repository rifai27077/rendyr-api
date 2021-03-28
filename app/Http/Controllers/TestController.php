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

            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at, 
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.total_amount) as total_amount,
                    sum( order_details.quantity) as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('product_names')
                    ->get();

                    for($a = 0; $a < count($data) ; $a++){
                        $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                        $data[$a]["variance"] = $variance[0]["name"];
                        }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        $dataName = explode("#",$data->product_names);
                        $name = $dataName[0]." ".$data->variance;
                        dd($name);
                        // return $name ;
                        // return $data->product_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        return $data->amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
                    ->make(true);
            // return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
}
