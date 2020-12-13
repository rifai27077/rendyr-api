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
use App\Models\Po;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\CashFlow;
use Carbon\Carbon;
use App\Models\Inventory;
use Database\Seeders\menuXRoleSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

     //Master
     
    //  public function expenseGeneral($id,$dateStart,$dateEnd,$type){
    //     if($type == "thismonth"){
    //         $data = CashFlow::where('outlet_id',$id)->whereMonth('created_at',$dateStart)->whereYear('created_at',$dateEnd)->get();
    //     }else if($type == "year"){
    //         $data = CashFlow::where('outlet_id',$id)->whereYear('created_at',$dateStart)->get();
    //     }else if($type == "lastmonth"){
    //         $data = CashFlow::where('outlet_id',$id)->whereMonth('created_at',$dateStart)->whereYear('created_at',$dateEnd)->get();
    //     }else{
    //         $data = CashFlow::where('outlet_id',$id)->whereBetween('created_at',[$dateEnd,$dateStart])->get();
    //     }

    //     return $data;
        
    // }
     public function index(Request $req)
     {
         try{
        // $arrAmount = [];
        

            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        //     $id = 2;

        //     // sum
        //     $general = CashFlow::with('expenseCategory')->where('outlet_id',$id)->whereBetween('created_at',[$dateStart,$dateEnd])->sum('amount');

        // $material = Po::with('productMaterial','expenseCategory')->where('outlet_id',$id)
        // ->whereBetween('po_date',[$dateStart,$dateEnd])->sum('total_amount');

        // $payroll = Payroll::with('user','expenseCategory')
        // ->where('outlet_id',$id)->sum('amount');

        // $expense = Expense::with('expenseCategory')->where('outlet_id',$id) 
        // ->whereBetween('created_at',[$dateStart,$dateEnd])->sum('amount');



        //     array_push($arrAmount,$general,$material,$payroll,$expense);
           
        //     return $arrAmount ;
        


        $data =Inventory::select('productMaterial.id ,productMaterial.name,quantity ,unit_price,productMaterial.sales_price ,updated_at')->join('productMaterial','inventory.product_material_id','=','productMaterial.id')->where('outlet_id',2)->whereBetween('updated_at',[$dateStart,$dateEnd])->get();

       
    
            

        // $dateStart = $req->start; 
        // $dateEnd = $req->end; 
        // $data = DB::select("SELECT B.id as `ID Barang`,B.name as `Nama Barang`,A.quantity as `Jumlah`,A.unit_price as `Harga Beli`,B.sales_price as `Harga Jual` FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");


        // $dateStart =Carbon::parse($req->start)->startOfDay()->toDateTimeString();
        // $dateEnd =  Carbon::parse($req->end)->endOfDay()->toDateTimeString();
        // $dateStart =Carbon::now()->format('m');
        // $dateEnd =  Carbon::now()->format('Y');

        // // $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
        // //     $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

        //     $data = DB::select("SELECT 
        //     A.transaction_date    AS 'Tanggal',
        //     B.product_id           AS 'Produk ID',
        //     B.product_name         AS 'Produk',
        //     D.name                AS 'Kategori',
        //     A.order_type_name     AS 'Jenis Order',
        //     B.quantity            AS 'Jumlah',
        //     C.sales_price        AS 'Harga Jual',
        //        B.total_amount         AS 'Total Harga Jual',
        //         (IFNULL((SELECT 
        //                     @modal := SUM(total_unit_price) 
        //                     FROM product_x_product_material E 
        //                     WHERE E.product_id = B.product_id ), 0))     AS 'Harga Beli',
        //     @total_modal := (@modal * B.quantity)                         AS 'Total Harga Beli',
        //     (B.total_amount - @total_modal)                             AS 'Untung / Rugi',
        //     (SELECT
        //          SUM(amount)
        //      FROM cash_flows
        //      WHERE
        //          outlet_id = $req->id
        //          AND transaction_date BETWEEN '2020-12-03 00:00:00' AND '2020-12-10 23:59:59'
        //          AND is_debit = 0
        //      ) AS 'Beban Lainnya'
        // FROM `orders` A
        // INNER JOIN order_details B ON B.order_id = A.id
        // INNER JOIN products C ON C.id = B.product_id
        // INNER JOIN product_categories D on D.id = C.product_category_id
        // WHERE 
        //     A.outlet_id = $req->id
        //     AND A.workstate_id = 2 #sudah bayar
        //     AND C.selling_type_id = 1 #filter by official product
        //     AND transaction_date BETWEEN '$dateStart' AND '$dateEnd'
        
        //     ");


        // $data = OrderDetail::with('product','product.productCategory','order')
        // ->where('outlet_id',2)->whereBetween('created_at',[$dateEnd,$dateStart])->groupBy('product_name')->get();

           
        // return response()->json($data);
            // $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,B.sales_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");

            return response()->json($data);
        // return response()->json($expense);
 
         } catch (\Exception $e) {
 
             // Return Exception Message
             return response()->json($e->getMessage(), 500);
 
         }
     }

}