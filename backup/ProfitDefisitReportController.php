<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use App\Models\EmployeeCommission;
use App\Models\Expense;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;


class ProfitDefisitReportController extends Controller
{
    public function index(Request $req)
    {

        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart = Carbon::parse($req->dateStart)
                ->startOfDay()
                ->toDateTimeString();

            $dateEnd = Carbon::parse($req->dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        $data = DB::select("SELECT  A.transaction_date  AS 'Tanggal', B.product_id AS 'ProdukID',SUM(B.promo_amount) AS 'promo', B.product_name AS 'Produk',B.quantity AS 'Jumlah', C.sales_price  AS 'HargaJual', B.final_amount AS 'TotalHargaJual', (IFNULL((SELECT @modal := SUM(total_unit_price) FROM product_x_product_material E WHERE E.product_id = B.product_id ), 0)) AS 'HargaBeli', @total_modal := (@modal * B.quantity) AS 'TotalHargaBeli', F.coupon_amount AS 'TotalCouponvoucher', F.final_amount AS 'TotalPendapatan', (B.total_amount - @total_modal) AS 'UntungRugi', (SELECT SUM(amount) FROM payrolls WHERE outlet_id = $req->id AND created_at BETWEEN '$dateStart' AND '$dateEnd') AS 'Gaji', (SELECT SUM(amount) FROM expenses A WHERE outlet_id = $req->id AND expense_date BETWEEN '$dateStart' AND '$dateEnd' ) AS 'PengeluaranOperasionalUmum', (SELECT SUM(FF.final_amount) FROM `orders` AA INNER JOIN order_details BB ON BB.order_id = AA.id INNER JOIN products CC ON CC.id = BB.product_id INNER JOIN product_categories DD on DD.id = CC.product_category_id INNER JOIN payments FF on FF.order_id = AA.id WHERE  AA.outlet_id = $req->id AND AA.workstate_id = 2 AND CC.selling_type_id = 2 AND AA.transaction_date BETWEEN '$dateStart' AND '$dateEnd' AND BB.deleted_at is NULL  ) AS 'PendapatanLainnya',(SELECT SUM(amount) FROM cash_flows WHERE outlet_id = $req->id AND transaction_date BETWEEN '$dateStart' AND '$dateEnd' AND is_debit = 0 ) AS 'BebanLainnya' FROM `orders` A INNER JOIN order_details B ON B.order_id = A.id INNER JOIN products C ON C.id = B.product_id INNER JOIN product_categories D on D.id = C.product_category_id INNER JOIN payments F on F.order_id = A.id WHERE A.outlet_id = $req->id AND A.workstate_id = 2 AND C.selling_type_id = 1 AND B.deleted_at is NULL AND A.transaction_date BETWEEN '$dateStart' AND '$dateEnd'");

        // // payroll
        // $payroll = Payroll::selectRaw('SUM(amount) as gaji')->where('outlet_id',$req->id)->whereBetween('created_at',[$dateStart , $dateEnd])->first();
        // // expense
        // $expense = Expense::selectRaw('SUM(amount) as PengeluaranOperasionalUmum')->where('outlet_id',$req->id)->whereBetween('expense_date',[$dateStart , $dateEnd])->first();
        // // cash flow
        // $cashFlow = CashFlow::selectRaw('SUM(amount) as BebanLainnya')->where([['outlet_id',$req->id],['is_debit','=',0]])->whereBetween('transaction_date',[$dateStart , $dateEnd])->first();

        // // order
        // $order = 

        // $data = [
        //     [
        //         "BebanLainnya" => $cashFlow['BebanLainnya'],
        //         "Gaji" => $payroll['gaji'] ?? 0,
        //         "HargaBeli" => 0,
        //         "HargaJual" => 0,
        //         "Jumlah" => 0,
        //         "PendapatanLainnya" => 0,
        //         "PengeluaranOperasionalUmum" => $expense['PengeluaranOperasionalUmum'] ?? 0,
        //         "Produk" => 0,
        //         "TotalCouponvoucher" => 0,
        //         "TotalHargaBeli" => 0,
        //         "TotalHargaJual" => 0,
        //         "TotalPendapatan" => 0,
        //         "UntungRugi" => 0,
        //         "promo" => 0
        //     ]
        // ];

        return response()->json($data);
    }

    public function commision(Request $req)
    {

        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart = Carbon::parse($req->dateStart)
                ->startOfDay()
                ->toDateTimeString();

            $dateEnd = Carbon::parse($req->dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        $data = EmployeeCommission::selectRaw("sum(fee_amount) as fee")
            ->where('outlet_id', $req->id)
            ->whereBetween('created_at', [$dateStart, $dateEnd])
            ->get();

        return response()->json($data);
    }
}
