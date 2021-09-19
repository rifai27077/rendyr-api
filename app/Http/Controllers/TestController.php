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
use App\Models\StockJournal;
use Mockery\Undefined;
use App\Models\ProductMaterial;

class TestController extends Controller
{

    public function index()
    {
        try {

            

            $data = OrderDetail::with('order')->where([
                ['outlet_id', 2],
                
            ])->selectRaw('MONTH(created_at) as month,SUM(final_amount) as final_amount,product_id')->groupBy(['product_id','month'])->orderBy('month')->get();

            
            // $debit = collect(CashFlow::where([
            //     ['is_debit', 1],
            //     ['outlet_id', 2]
            // ])->get())->map(function ($item) {
            //     $item['debit'] = $item->amount;
            //     $item['kredit'] = 0;
            //     return $item;
            // });
            // $data = $debit;

           
            // $data = OrderDetail::with('order')->where([
            //     ['outlet_id', 2],
            //     ['product_id', 8]
            // ])->selectRaw('DAY(created_at) as date,SUM(final_amount) as final_amount,SUM(quantity) as quantity')->groupBy('date')->get();
            // // if($req->product){
            //         // $product = json_decode($req->product);
            //         $in->whereIn('product_material_id',[8]);
            //         $out->whereIn('product_material_id',[8]);
            // // }
    
            // // if ($req->startDate && $req->endDate) {
            //     $in->WhereBetween('created_at', [Carbon::now()->startOfDay()->format('Y-m-d h:i:s'), Carbon::now()->endOfDay()->format('Y-m-d h:i:s')]);
            //     $out->WhereBetween('created_at', [Carbon::now()->startOfDay()->format('Y-m-d h:i:s'), Carbon::now()->endOfDay()->format('Y-m-d h:i:s')]);
            // // }
            
            // $data['product_material_id'] = $data->productMaterial->name;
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
