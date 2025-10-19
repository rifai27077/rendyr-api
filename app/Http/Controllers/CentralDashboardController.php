<?php

namespace App\Http\Controllers;


use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Outlet;

class CentralDashboardController extends Controller
{
    public function getOutlets(Request $req)
    {
        try {
            $data = Outlet::where('company_id', $req->company_id)->get();

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getOutletFirst(Request $req)
    {
        try {
            $data = Outlet::where('company_id', $req->company_id)->first();

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function generalGrouping(Request $req)
    {
        try {

            $yesterdayStart = Carbon::now()->subDay()->startOfDay()->format('Y-m-d H:i:s');
            $yesterdayEnd = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');

            $nowStart =  Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $nowEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT
            (SELECT  
                    SUM(B.final_amount_after_quote)
            FROM `orders` A
            INNER JOIN order_details B ON B.order_id = A.id
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$nowStart' AND '$nowEnd'
                AND A.deleted_at IS NULL
                AND B.deleted_at IS NULL
                ) AS 'penjualan_hari_ini',
            (SELECT 
                    SUM(B.final_amount_after_quote)
            FROM `orders` A
            INNER JOIN order_details B ON B.order_id = A.id
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$yesterdayStart' AND '$yesterdayEnd'
                AND A.deleted_at IS NULL
                AND B.deleted_at IS NULL
                ) AS 'penjualan_kemarin',
            (SELECT 
                COUNT(A.id)
            FROM `orders` A
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$nowStart' AND '$nowEnd'
                AND A.deleted_at IS NULL
                ) AS 'transaksi_hari_ini',
            (SELECT 
                COUNT(A.id)
            FROM `orders` A
            WHERE 
                A.workstate_id = 2
                AND A.outlet_id = $req->outlet_id
                AND transaction_date BETWEEN '$yesterdayStart' AND '$yesterdayEnd'
                AND A.deleted_at IS NULL
                ) AS 'transaksi_kemarin'
            ");

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Chart product 
    public function productGrouping(Request $req)
    {

        try {

            // $data = OrderDetail::selectRaw('products.name as name, sum(order_details.final_amount_after_quote) as amount')
            //     ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
            //     ->where('order_details.outlet_id', $req->id)
            //     ->whereBetween('order_details.created_at', [Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s'),Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            //     ->groupBy('products.id')
            //     ->limit(5)
            //     ->orderBy('amount', 'DESC')
            //     ->get();

            $data = OrderDetail::selectRaw('products.name as name, sum(order_details.final_amount_after_quote) as amount')
                ->join('products', 'order_details.product_id', '=', 'products.id')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->where('order_details.outlet_id', $req->id)
                ->whereNull('products.deleted_at')
                ->whereBetween('order_details.created_at', [
                    Carbon::now()->subDays(28)->startOfDay(),
                    Carbon::now()->endOfDay()
                ])
                ->groupBy('products.id', 'products.name')
                ->limit(5)
                ->where('orders.workstate_id', 2)
                ->orderBy('amount', 'DESC')
                ->get();



            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Chart Category
    public function categoryGrouping(Request $req)
    {

        try {

            $data = OrderDetail::selectRaw('product_categories.name as name , sum(order_details.final_amount_after_quote) as amount')
                ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
                ->leftJoin('product_categories', 'products.product_category_id', '=', 'product_categories.id')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->where('order_details.outlet_id', $req->id)
                ->whereNull('products.deleted_at')
                ->whereBetween('order_details.created_at', [Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                ->groupBy('products.product_category_id')
                ->limit(5)
                ->where('orders.workstate_id', 2)
                ->orderBy('amount', 'DESC')
                ->get();

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // average 
    public function avgSelling(Request $req)
    {
        try {

            $last = Carbon::now()->startOfMonth()->startOfDay();
            $now = Carbon::tomorrow()->endOfDay();

            $date = $last->diffInDays($now);
            $data = Order::selectRaw(' SUM(order_details.final_amount_after_quote) as average')
                ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->outlet_id)
                ->whereBetween('transaction_date', [Carbon::now()->startOfMonth()->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                ->get('average');
            $data['0']['average'] = round($data['0']['average'] / $date);

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // daily chart report
    // selling per hour
    public function sellingPerHour(Request $req)
    {

        // name = jam
        // amount = penjualan_perjam

        $startDate = Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        $data = Order::selectRaw('concat(hour(transaction_date),":00") as name, sum(final_amount_after_quote) as amount')
            ->where([['outlet_id', $req->id], ['workstate_id', 2]])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('name')
            ->orderBy('name')
            ->get();

        return response()->json($data);
    }

    // order per hour
    public function orderPerHour(Request $req)
    {
        // name = jam
        // amount = order_perjam

        $startDate = Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        $data = Order::selectRaw('concat(hour(transaction_date),":00") as name, count(id) as amount')
            ->where([['outlet_id', $req->id], ['workstate_id', 2]])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('name')
            ->orderBy('name')
            ->get();

        return response()->json($data);
    }

    // selling per day
    public function sellingPerDay(Request $req)
    {

        $startDate = Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        $data = Order::selectRaw('dayname(transaction_date) as name, sum(final_amount_after_quote) as amount')
            ->where([['outlet_id', $req->id], ['workstate_id', 2]])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('name')
            ->orderBy('name')
            ->get();

        return response()->json($data);
    }

    // selling per day
    public function sellingWeek(Request $req)
    {
        // name = tanggal
        // amount = penjualan_perhari

        $startDate = Carbon::now()->subDays(6)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        $data = Order::selectRaw('date(transaction_date) as name, sum(final_amount_after_quote) as amount')
            ->where([['outlet_id', $req->id], ['workstate_id', 2]])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('name')
            ->orderBy('name')
            ->get();

        return response()->json($data);
    }

    // order per day
    public function orderPerDay(Request $req)
    {
        // name = hari
        // amount = order_perhari

        $startDate = Carbon::now()->subDays(28)->startOfDay()->format('Y-m-d H:i:s');
        $endDate = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        $data = Order::selectRaw('dayname(transaction_date) as name, count(id) as amount')
            ->where([['outlet_id', $req->id], ['workstate_id', 2]])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('name')
            ->orderBy('name')
            ->get();


        return response()->json($data);
    }
}
