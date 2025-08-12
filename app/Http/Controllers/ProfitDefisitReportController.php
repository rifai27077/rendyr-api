<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use App\Models\EmployeeCommission;
use App\Models\Expense;
use App\Models\MarketingFeeHistory;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payroll;
use App\Models\Po;
use App\Models\Product;
use App\Models\ReturnStock;
use App\Models\SaleOrder;
use App\Models\SellingReturn;
use App\Models\StockJournal;
use Illuminate\Database\Eloquent\Builder;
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

        // $data = DB::select("SELECT  A.transaction_date  AS 'Tanggal', B.product_id AS 'ProdukID',SUM(B.promo_amount) AS 'promo', B.product_name AS 'Produk',B.quantity AS 'Jumlah', C.sales_price  AS 'HargaJual', B.final_amount_after_quote AS 'TotalHargaJual', (IFNULL((SELECT @modal := SUM(total_unit_price) FROM product_x_product_material E WHERE E.product_id = B.product_id ), 0)) AS 'HargaBeli', @total_modal := (@modal * B.quantity) AS 'TotalHargaBeli', F.coupon_amount AS 'TotalCouponvoucher', F.final_amount_after_quote AS 'TotalPendapatan', (B.total_amount - @total_modal) AS 'UntungRugi', (SELECT SUM(amount) FROM payrolls WHERE outlet_id = $req->id AND created_at BETWEEN '$dateStart' AND '$dateEnd') AS 'Gaji', (SELECT SUM(amount) FROM expenses A WHERE outlet_id = $req->id AND expense_date BETWEEN '$dateStart' AND '$dateEnd' ) AS 'PengeluaranOperasionalUmum', (SELECT SUM(FF.final_amount_after_quote) FROM `orders` AA INNER JOIN order_details BB ON BB.order_id = AA.id INNER JOIN products CC ON CC.id = BB.product_id INNER JOIN product_categories DD on DD.id = CC.product_category_id INNER JOIN payments FF on FF.order_id = AA.id WHERE  AA.outlet_id = $req->id AND AA.workstate_id = 2 AND CC.selling_type_id = 2 AND AA.transaction_date BETWEEN '$dateStart' AND '$dateEnd' AND BB.deleted_at is NULL  ) AS 'PendapatanLainnya',(SELECT SUM(amount) FROM cash_flows WHERE outlet_id = $req->id AND transaction_date BETWEEN '$dateStart' AND '$dateEnd' AND is_debit = 0 ) AS 'BebanLainnya' FROM `orders` A INNER JOIN order_details B ON B.order_id = A.id INNER JOIN products C ON C.id = B.product_id INNER JOIN product_categories D on D.id = C.product_category_id INNER JOIN payments F on F.order_id = A.id WHERE A.outlet_id = $req->id AND A.workstate_id = 2 AND C.selling_type_id = 1 AND B.deleted_at is NULL AND A.transaction_date BETWEEN '$dateStart' AND '$dateEnd'");

        // payroll
        $payroll = Payroll::selectRaw('SUM(amount) as gaji')->where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->first();
        // expense
        $expense = Expense::selectRaw('SUM(amount) as PengeluaranOperasionalUmum')->where('outlet_id', $req->id)->whereBetween('expense_date', [$dateStart, $dateEnd])->first();
        // cash flow
        $cashFlow = CashFlow::selectRaw('SUM(amount) as BebanLainnya')->where([['outlet_id', $req->id], ['is_debit', '=', 0]])->whereBetween('transaction_date', [$dateStart, $dateEnd])->first();

        // referal ,promo , coupon , membership and discounting
        $referal = Order::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(referal_discount_amount) as referal')->first();
        $selling_partner = MarketingFeeHistory::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(fee_amount) as selling_partner')->first();
        $coupon = OrderDetail::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(coupon_amount) as coupon')->first();
        $membership = OrderDetail::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(membership_discount_amount) as membership')->first();
        $promo = OrderDetail::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(promo_amount*quantity) as promo')->first();
        $discounting = $coupon['coupon'] + $membership['membership'] + $promo['promo'];

        // employee commission
        $employeeCom = EmployeeCommission::selectRaw('SUM(fee_amount) as komisiPegawai')->where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->first();
        // online commission
        $onlineCom = OrderDetail::where([['outlet_id', $req->id], ['is_employee_commission', 1]])->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(commission_amount) as komisiOnline')->first();

        // retur
        $return = SellingReturn::selectRaw('SUM(return_amount) as retur')->where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->first();

        // selling

        // pendapatan
        // $sellingTotal = OrderDetail::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(total_amount) as totalHargaJual')->first();
        $sellingFinal = OrderDetail::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->selectRaw('SUM(final_amount_after_quote) as totalPendapatan')->whereHas('order', function (Builder $q) {
            $q->where('workstate_id', 2);
        })->first();
        $po = Po::where('outlet_id', $req->id)->whereBetween('po_date', [$dateStart, $dateEnd])->selectRaw('SUM(total_amount) as pembelianStok')->first();
        $so_without_customer = SaleOrder::where('outlet_id', $req->id)->whereBetween('so_date', [$dateStart, $dateEnd])->where('customer_id', null)->selectRaw('SUM(total_amount) as pengeluaranStokNonPelanggan')->first();
        $so_with_customer = SaleOrder::where('outlet_id', $req->id)->whereBetween('so_date', [$dateStart, $dateEnd])->where('customer_id', '!=', null)->selectRaw('SUM(total_amount) as pengeluaranStokDenganPelanggan')->first();
        // modal produk retail
        $mProduct = OrderDetail::where('order_details.outlet_id', $req->id)
            ->whereBetween('created_at', [$dateStart, $dateEnd])
            ->with('product.productXProductMaterials', 'product.parentProductBundle')
            ->get();

        $modalProduct = 0;
        $modalBundle = 0;

        foreach ($mProduct as $key => $val) {

            // harga modal produk retail dan resep
            if ($val->product && $val->product->is_bundle == 0) {
                $data = $val->product->productXProductMaterials()->get();
                foreach ($data as $index => $value) {
                    $modalProduct = $modalProduct + ($value['total_unit_price'] * intVal($val->quantity));
                }
            }
            // harga modal produk bundle
            else if ($val->product && $val->product->is_bundle == 1) {
                $data = $val->product->parentProductBundle()->get();
                foreach ($data as $index => $value) {
                    $product = Product::with('productXProductMaterials')->where('id', $value->content_product_id)->get();
                    foreach ($product as $in => $v) {
                        $material = $v->productXproductMaterials()->get();
                        foreach ($material as $i => $d) {
                            $modalBundle = $modalBundle + ($d['total_unit_price'] * intVal($val->quantity));
                        }
                    }
                }
            }
        }

        // all modal
        $modalProduct = $modalProduct + $modalBundle;

        // pajak
        $tax = OrderDetail::where('outlet_id', $req->id)->whereBetween('created_at', [$dateStart, $dateEnd])->whereHas('order', function (Builder $q) {
            $q->where('workstate_id', 2);
        })->selectRaw('SUM(tax_amount) as tax')->first();


        $data = [
            [
                "BebanLainnya" => $cashFlow['BebanLainnya'],
                "Gaji" => $payroll['gaji'] ?? 0,
                // "HargaBeli" => 0,
                // "HargaJual" => 0,
                // "Jumlah" => 0,
                "PendapatanLainnya" => 0,
                "PengeluaranOperasionalUmum" => $expense['PengeluaranOperasionalUmum'] ?? 0,
                // "Produk" => 0,
                "TotalDiscounting" => $discounting,
                "TotalHargaBeli" => $modalProduct,
                // "TotalHargaJual" => $sellingTotal['totalHargaJual'],
                "TotalHargaJual" => intVal($sellingFinal['totalPendapatan']) - intVal($tax['tax']),
                "TotalPendapatan" => $sellingFinal['totalPendapatan'],
                "UntungRugi" => 0,
                "referal" => $referal['referal'] ?? 0,
                "sellingPartner" => $selling_partner['selling_partner'] ?? 0,
                "coupon" => $coupon['coupon'] ?? 0,
                "promo" => $promo['promo'] ?? 0,
                "membership" => $membership['membership'] ?? 0,
                "onlineCommission" => $onlineCom['komisiOnline'] ?? 0,
                "employeeCommission" => $employeeCom['komisiPegawai'] ?? 0,
                "return_stock" => $return['retur'] ?? 0,
                "pajak" => $tax['tax'],
                "pembelianStok" => $po['pembelianStok'],
                "pengeluaranStokNonPelanggan" => $so_without_customer['pengeluaranStokNonPelanggan'],
                "pengeluaranStokDenganPelanggan" => $so_with_customer['pengeluaranStokDenganPelanggan'],
                "periode" => "Tanggal " . Carbon::parse($dateStart)->format('d-m-Y') . " s/d " . Carbon::parse($dateEnd)->format('d-m-Y')
            ]
        ];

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
