<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\CarbonPeriod;

class OrderDetailController extends Controller
{

    // get by product id
    public function getDataTableByProductId(Request $req, $productId)
    {
        $data = OrderDetail::with('order:id,code,customer_name')->where([
            ['order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['order_details.product_id', $productId]
        ]);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('order_details.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('amount', function ($data) {
                return 'Rp ' . number_format($data->amount);
            })
            ->editColumn('total_amount', function ($data) {
                return 'Rp ' . number_format($data->total_amount);
            })
            ->editColumn('quantity', function ($data) {
                if (fmod($data->quantity, 1) % 1 == 0) {
                    return intval($data->quantity);
                } else {
                    return number_format($data->quantity, 2);
                }
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->orderColumn('quantity', function ($query, $order) {
                $query->reorder('quantity', $order);
            })
            ->orderColumn('amount', function ($query, $order) {
                $query->reorder('amount', $order);
            })
            ->orderColumn('total_amount', function ($query, $order) {
                $query->reorder('total_amount', $order);
            })
            ->orderColumn('created_at', function ($query, $order) {
                $query->reorder('created_at', $order);
            })
            ->make(true);
    }

    // get graphic by product id
    public function getGraphicByProductId(Request $req, $productId)
    {
        $data = OrderDetail::with('order')->where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['product_id', $productId]
        ])->selectRaw('DAY(created_at) as date,SUM(final_amount) as final_amount,SUM(quantity) as quantity')
            ->groupBy('date')
            ->get();
        // response
        return response()->json($data);
    }

    // general product annual
    public function generalGraphicYear(Request $req)
    {
        $data = OrderDetail::with('order')->where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        ])->whereBetween('created_at', [Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->selectRaw('MONTH(created_at) as month,final_amount_after_quote as final_amount,quantity,product_id,product_name')->orderBy('month')->get();
        // response
        return response()->json($data);
    }

    // general product monthly
    public function generalGraphicMonth(Request $req)
    {
        $data = OrderDetail::with('order')->where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        ])->whereBetween('created_at', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->selectRaw('DATE(created_at) as day,MONTH(created_at) as month,final_amount_after_quote as final_amount,quantity,product_id,product_name')->orderBy('day')->get();
        // response
        return response()->json($data);
    }

    // general product category monthly
    public function generalGraphicCategoryMonth(Request $req)
    {
        $data = Order::selectRaw('
        product_categories.id as product_category_id,
        product_categories.name as product_category_name,
        DATE(order_details.created_at) as day,
        order_details.final_amount_after_quote as final_amount')
            ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
            ->Join('products', 'products.id', '=', 'order_details.product_id')
            ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
            ->whereBetween('order_details.created_at', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->where('orders.workstate_id', 2)
            ->where('orders.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->where('order_details.deleted_at', null)
            ->orderBy('day')
            ->get();
        // response
        return response()->json($data);
    }

    // general product category
    public function generalGraphicCategory(Request $req)
    {
        $data = Order::selectRaw('
        product_categories.id as product_category_id,
        product_categories.name as product_category_name,
        MONTH(order_details.created_at) as month,
        order_details.final_amount_after_quote  as final_amount')
            ->whereBetween('order_details.created_at', [Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
            ->Join('products', 'products.id', '=', 'order_details.product_id')
            ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
            ->where('orders.workstate_id', 2)
            ->where('orders.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->where('order_details.deleted_at', null)
            ->orderBy('month')
            ->get();
        // response
        return response()->json($data);
    }

    // graphic by product id monthly
    public function graphicByProductIdMonth(Request $req, $productId)
    {
        $orderDetail = OrderDetail::where('created_at', '>=', Carbon::now()->subDays(30))
            ->where([
                ['product_id', $productId],
                ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ])
            ->selectRaw('SUM(final_amount_after_quote) as final_amount, date_format(created_at, "%d-%m-%Y") as transaction_date')
            ->groupBy('transaction_date')->get();
        $periodes = CarbonPeriod::create(Carbon::now()->subDays(29)->format('Y-m-d'), Carbon::now()->addDay()->format('Y-m-d'));
        $periodes = $periodes->toArray();
        for ($a = 0; $a < count($periodes); $a++) {
            $periodes[$a] = $periodes[$a]->format('d-m-Y');
        }
        // response
        $data = [
            'value' => [],
            'data' => $orderDetail->pluck(
                'final_amount',
                'transaction_date'
            ),
            'categories' => $periodes,
            'periodes' => $periodes
        ];
        return response()->json($data);
    }

    // graphic by product id annual
    public function graphicByProductIdYear(Request $req, $productId)
    {
        $periodes = CarbonPeriod::create(Carbon::now()->subDays(365)->format('Y-m-d'), '1 month', Carbon::now()->format('Y-m-d'));
        $periodes = $periodes->toArray();
        // $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
        $monthNumber = [];
        for ($a = 0; $a < count($periodes); $a++) {
            array_push($monthNumber, $periodes[$a]->format('Y-m'));
            if ($periodes[$a]->format('F') == "January") {
                $periodes[$a] =  "Januari " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "February") {
                $periodes[$a] =  "Februari " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "March") {
                $periodes[$a] =  "Maret " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "May") {
                $periodes[$a] =  "Mei " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "June") {
                $periodes[$a] =  "Juni " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "July") {
                $periodes[$a] =  "Juli " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "August") {
                $periodes[$a] =  "Agustus " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "October") {
                $periodes[$a] =  "Oktober " . $periodes[$a]->format('Y');
            } else if ($periodes[$a]->format('F') == "December") {
                $periodes[$a] =  "Desember " . $periodes[$a]->format('Y');
            } else {
                $periodes[$a] =  $periodes[$a]->format('F Y');
            }
        }
        $orderDetail = OrderDetail::where('created_at', '>=', Carbon::now()->subDays(365)->format('Y-m-d'))
            ->where([
                ['product_id', $productId],
                ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ])
            ->selectRaw('SUM(final_amount_after_quote) as final_amount, date_format(created_at, "%Y-%m") as transaction_date')
            ->groupBy('transaction_date')->get();
        // response
        $data = [
            'value' => [],
            'data' => $orderDetail->pluck(
                'final_amount',
                'transaction_date'
            ),
            'categories' => $periodes,
            'month_number' => $monthNumber
        ];
        return response()->json($data);
    }

}
