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
use App\Models\Quotation;
use App\Models\QuotationDetail;
use App\Models\DeliveryOrder;


class TestController extends Controller
{

    public function index()
    {
        try {

            // $data = OrderDetail::where('outlet_id',2)->selectRaw('SUM(quantity) as quantity, product_id')->groupBy('product_id')->orderBy('quantity','DESC')->get();

            // foreach ($data as $index => $datas) {
            //     $product = Product::find($datas['product_id']);
            //     // var_dump($index);
                
            //     if($index >= 0 && $index <=2){
            //         $product->rate = 5;
            //     }else if($index >= 3 && $index <=9){
            //         $product->rate = 3;

            //     }else if($index >= 10 && $index <=14){
            //         $product->rate = 2;

            //     }else if($index >= 15 && $index <=19){
            //         $product->rate = 1;

            //     }
            //     $product->save();
            // }
                // $end = Carbon::parse($outlet->end_date);
                // $dateDiff = Carbon::now()->diffInDays($end);
                // $endDate = Carbon::now()->addDays($subscription->days+$dateDiff)->format('Y-m-d');
            
            // $data = QuotationDetail::where('outlet_id', $req->outlet_id)->where('quotation_id',$id)->selectRaw('*,SUM(total_discount_amount) as discount_amount');           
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

               
            $dateStart = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            // dd($dateStart,$dateEnd);

            // $now = Carbon::now();
            // $end = Carbon::now()->addDays(20)->format('Y-m-d H:i:s');
            // $dateDiff = Carbon::parse($end)->diffInDays($now); 
            // $endDate = Carbon::now()->addDays(90+$dateDiff)->format('Y-m-d');
            // dd($endDate);
            // $data = Product::has('productXProductMaterials')->has('productCategory')->where([
            //     ['products.outlet_id', $req->outlet_id],
            //     ['selling_type_id', 1],
            //     ['is_sales', 1]
            // ])
            // ->join('order_details','order_details.product_id','=','products.id')
            // ->selectRaw('SUM(final_amount) as final_amount, SUM(quantity) as quantity,products.name')
            // ->groupBy('products.id')
            // ->orderBy('quantity','DESC')
            // ->limit(10)
            // ->get();
            // $data = OrderDetails::where('outlet_id',2)->whereBetween('created_at',[Carbon::now()->subDays(30)->format('Y-m-d H:i:s'),Carbon::now()->format('Y-m-d H:i:s')])->get();

            $data = DeliveryOrder::whereId(1)->first();
            if($data){
                $order_details = OrderDetail::where('order_id', $data->order_id)->join('products','products.id','=','order_details.product_id')->get();
                $data->order_item_list = $order_details;
                

                $data->invoice_date_display = Carbon::parse($data->invoice_date)->format('d F Y');
            }
            
// var_dump($data->order_item_list);
die;

            // Return JSON
            return response()->json($data);


        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
}
