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
use Yajra\DataTables\DataTables;

class TestController extends Controller
{

    public function index()
    {
        try {

            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                orders.transaction_date     as created_at, 
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                order_details.amount        as amount,
                product_categories.name     as product_category_name,
                sum(order_details.total_amount) as total_amount,
                sum( order_details.quantity) as quantity')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', 2)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('product_name')
                ->get();

            
                // return DataTables::of($data)
                // ->addIndexColumn()
                // ->editColumn('created_at', function ($data) {
                //     return date('d-m-Y', strtotime($data->created_at));
                // })
                // ->addColumn('product_name', function ($data) {
                //     return $data->product_name + $data->productVariance->name;
                // })
                // ->addColumn('product_category_name', function ($data) {
                //     return $data->product_category_name;
                // })
                // ->addColumn('amount', function ($data) {
                //     $amount = "Rp " . number_format($data->amount);
                //     return $amount;
                // })
                // ->addColumn('quantity', function ($data) {
                //     return $data->quantity;
                // })
                // ->addColumn('total_amount', function ($data) {
                //     $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                //     return $dataAmount;
                // })
                // // ->removeColumn('id')
                // ->make(true);
            return response()->json($data->orderDetails->productVariance);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
}