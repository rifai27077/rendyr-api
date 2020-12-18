<?php

namespace App\Http\Controllers;

use App\Models\Absence;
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
        //  try{
        //     $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
        //     $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        //     $id = 2;

        //     $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
        //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
        //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
        //     ->where('order_details.outlet_id',$id)
        //     ->groupBy(DB::raw('date(order_details.updated_at)'))
        //     ->orderBy('order_details.updated_at', 'ASC')
        //     ->get();

        //     return response($data);

        try {
            $dateStart = '2020-12-03 00:00:00';
            $dateEnd = '2020-12-18 00:00:00';
            $req->id = 2;

            $data = DB::select("SELECT 
                A.transaction_date      AS 'Tanggal',            
                B.product_id            AS 'ProdukID',
                B.product_name          AS 'Produk',
                B.quantity              AS 'Jumlah',
                C.sales_price           AS 'HargaJual',
                B.total_amount          AS 'TotalHargaJual',
                   (IFNULL((SELECT 
                               @modal := SUM(total_unit_price) 
                               FROM product_x_product_material E 
                               WHERE E.product_id = B.product_id ), 0))     AS 'HargaBeli',
               @total_modal := (@modal * B.quantity)                        AS 'TotalHargaBeli',        #harga pokok penjualan
               F.coupon_amount                                              AS 'TotalCouponvoucher',
               F.final_amount                                               AS 'TotalPendapatan',        #penjualan produk
               (B.total_amount - @total_modal)                              AS 'UntungRugi',
           
               (SELECT
                   SUM(amount)
                FROM payrolls
                WHERE
                    outlet_id = $req->id
                    AND payroll_date BETWEEN '$dateStart' AND '$dateEnd'
               ) AS 'Gaji',                                                                            # biaya gaji karyawan (ambil data pertama)
               
               (SELECT 
                    SUM(amount)
                FROM expenses A
                WHERE
                    outlet_id = $req->id
                    AND expense_category_id = 1 # kategori umum
                    AND expense_date BETWEEN '$dateStart' AND '$dateEnd'
               ) AS 'PengeluaranOperasionalUmum', # pengeluaran operasional umum (ambil data pertama)    
           
               (SELECT 
                    SUM(FF.final_amount)
                FROM `orders` AA
                INNER JOIN order_details BB ON BB.order_id = AA.id
                INNER JOIN products CC ON CC.id = BB.product_id
                INNER JOIN product_categories DD on DD.id = CC.product_category_id
                INNER JOIN payments FF on FF.order_id = AA.id
                WHERE 
                    AA.outlet_id = $req->id
                    AND AA.workstate_id = 2 #sudah bayar
                    AND CC.selling_type_id = 2 #filter by official product
                    AND AA.transaction_date BETWEEN '$dateStart' AND '$dateEnd'
               ) AS 'PendapatanLainnya',  # pendapatan lainnya (ambil data pertama)
               
               
               (SELECT
                    SUM(amount)
                FROM cash_flows
                WHERE
                    outlet_id = $req->id
                    AND transaction_date BETWEEN '$dateStart' AND '$dateEnd'
                    AND is_debit = 0
                ) AS 'BebanLainnya'  # beban lainnya (ambil data pertama)
                
                
                FROM `orders` A
                INNER JOIN order_details B ON B.order_id = A.id
                INNER JOIN products C ON C.id = B.product_id
                INNER JOIN product_categories D on D.id = C.product_category_id
                INNER JOIN payments F on F.order_id = A.id
                WHERE 
                    A.outlet_id = $req->id
                    AND A.workstate_id = 2 #sudah bayar
                    AND C.selling_type_id = 1 #filter by official product
                    AND A.transaction_date BETWEEN '$dateStart' AND '$dateEnd'
            ");






            // $data = Absence::selectRaw('users.name, absences.come_time, absences.return_time, absences.come_image, absences.return_image')
            // ->leftJoin('users','users.id','=','absences.user_id')
            // ->where('absences.user_id',$req->id)
            // ->whereMonth('absences.created_at',Carbon::now()->format('m'))
            // ->get();

           

            // return $data;
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
