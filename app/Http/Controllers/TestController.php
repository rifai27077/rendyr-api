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
use App\Models\ProductXProductMaterial;
use App\Helpers\StockJournalHelper;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use App\Models\SaleOrder;


class TestController extends Controller
{

    public function index()
    {
        try {

            $po = Po::where('outlet_id', 2)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('po.product_material_id ,supplier_id , Null as customer_id,po.quantity,po.unit_price,po.total_amount,po.created_at as dates,Null as so_number');

            $data = SaleOrder::where('outlet_id', 2)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('sale_orders.product_material_id,Null as suplier_id,customer_id as customer_id,sale_orders.quantity,sale_orders.unit_price,sale_orders.total_amount,so_date as dates,so_number')->unionAll($po)->get();

            // $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            //     $dateEnd = Carbon::now()->endOfMonth()->format('Y-m-d H:i:s');

               
            // $dateStart = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');
            // $dateEnd = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');

            // dd($dateStart,$dateEnd);
            return response()->json($data);


        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
}
