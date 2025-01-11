<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\CarbonPeriod;
use DateInterval;
use DateTime;
use Illuminate\Support\Facades\DB;

class OrderDetailController extends Controller
{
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
                return date('d-m-Y H:i', strtotime($data->created_at));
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

    public function fetchByProductId(Request $req, $productId)
    {
        $data = OrderDetail::select('order_details.*', 'orders.transaction_date')
            ->join('orders', function ($join) {
                $join->on('orders.id', '=', 'order_details.order_id');
            })->with('order:id,code,customer_name,transaction_date')->where([
                ['order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['order_details.product_id', $productId]
            ]);
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('orders.transaction_date', 'DESC')
                ->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->orderBy('orders.transaction_date', 'DESC')
                ->get();
        }
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    public function getGraphicByProductId(Request $req, $productId)
    {
        $data = OrderDetail::join('orders', function ($join) {
            $join->on('orders.id', '=', 'order_details.order_id');
        })->where([
            ['order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['orders.workstate_id', Constant::$ORDER_PAID],
            ['order_details.product_id', $productId]
        ])->selectRaw('DAY(orders.transaction_date) as date, SUM(order_details.final_amount) as final_amount, SUM(order_details.quantity) as quantity')
            ->groupBy('date')
            ->get();
        // response
        return response()->json($data);
    }

    public function generalGraphicYear(Request $req)
    {
        $data = OrderDetail::join('orders', function ($join) {
            $join->on('orders.id', '=', 'order_details.order_id');
        })->where([
            ['order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['orders.workstate_id', Constant::$ORDER_PAID]
        ])->whereBetween('orders.transaction_date', [Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->select(
                DB::raw('MONTH(orders.transaction_date) as month'),
                DB::raw('YEAR(orders.transaction_date) as date'),
                'order_details.final_amount_after_quote as final_amount',
                'order_details.quantity',
                'order_details.product_id',
                'order_details.product_name'
            )->orderBy('month')->get();
        // response
        return response()->json($data);
    }

    public function generalGraphicMonth(Request $req)
    {
        $data = OrderDetail::join('orders', function ($join) {
            $join->on('orders.id', '=', 'order_details.order_id');
        })->where([
            ['order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['orders.workstate_id', Constant::$ORDER_PAID]
        ])->whereBetween('orders.transaction_date', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->select(
                DB::raw('DATE(orders.transaction_date) as day'),
                DB::raw('MONTH(orders.transaction_date) as month'),
                'order_details.final_amount_after_quote as final_amount',
                'order_details.quantity',
                'order_details.product_id',
                'order_details.product_name'
            )->orderBy('day')->get();
        // response
        return response()->json($data);
    }

    public function generalGraphicCategoryMonth(Request $req)
    {
        $data = Order::selectRaw('
        product_categories.id as product_category_id,
        product_categories.name as product_category_name,
        DATE(orders.transaction_date) as day,
        order_details.final_amount_after_quote as final_amount')
            ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
            ->Join('products', 'products.id', '=', 'order_details.product_id')
            ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
            ->whereBetween('orders.transaction_date', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->where('orders.workstate_id', 2)
            ->where('orders.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->where('order_details.deleted_at', null)
            ->orderBy('day')
            ->get();
        // response
        return response()->json($data);
    }

    public function generalGraphicCategory(Request $req)
    {
        $data = Order::selectRaw('
        product_categories.id as product_category_id,
        product_categories.name as product_category_name,
        MONTH(orders.transaction_date) as month,
        YEAR(orders.transaction_date) as date,
        order_details.final_amount_after_quote  as final_amount')
            ->whereBetween('orders.transaction_date', [Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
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

    public function graphicByProductIdMonth(Request $req, $productId)
    {
        $orderDetail = OrderDetail::join('orders', function ($join) {
            $join->on('orders.id', '=', 'order_details.order_id');
        })->whereBetween('orders.transaction_date', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->where([
                ['order_details.product_id', $productId],
                ['order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['orders.workstate_id', Constant::$ORDER_PAID]
            ])
            ->selectRaw('SUM(order_details.final_amount_after_quote) as final_amount, date_format(orders.transaction_date, "%d-%m-%Y") as transaction_date')
            ->groupBy('transaction_date')->get();


        $periodes = CarbonPeriod::create(Carbon::now()->subDays(29)->format('Y-m-d'), Carbon::now()->addDay()->format('Y-m-d'));
        $periodes = $periodes->toArray();
        for ($a = 0; $a < count($periodes); $a++) {
            $periodes[$a] = $periodes[$a]->format('d-m-Y');
        }

        $result = [];
        foreach ($orderDetail as $item) {
            $date = $item["transaction_date"];
            $amount = (float) $item["final_amount"];
            if (!isset($result[$date])) {
                $result[$date] = 0;
            }
            $result[$date] += $amount;
        }

        // Mengubah hasil ke format yang diinginkan
        foreach ($result as $date => $amount) {
            $result[$date] = number_format($amount, 2, '.', '');
        }


        // response
        $data = [
            'value' => [],
            // 'data' => $orderDetail->pluck(
            //     'final_amount',
            //     'transaction_date'
            // ),
            'data' => $result,
            'categories' => $periodes,
            'periodes' => $periodes
        ];
        return response()->json($data);
    }

    public function graphicByProductIdYear(Request $req, $productId)
    {
        $periodes = CarbonPeriod::create(Carbon::now()->subDays(365)->format('Y-m-d'), '1 month', Carbon::now()->format('Y-m-d'));
        $periodes = $periodes->toArray();

        $start_date = Carbon::now()->subDays(365)->startOfMonth();
        $end_date = Carbon::now()->startOfMonth();
        $periodes = CarbonPeriod::create($start_date, '1 month', $end_date)->toArray();

        // $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
        $monthNumber = [];
        $filteredPeriodes = [];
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

        $orderDetail = OrderDetail::join('orders', function ($join) {
            $join->on('orders.id', '=', 'order_details.order_id');
        })->whereBetween('orders.transaction_date', [Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->where([
                ['order_details.product_id', $productId],
                ['order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['orders.workstate_id', Constant::$ORDER_PAID]
            ])
            ->selectRaw('SUM(order_details.final_amount_after_quote) as final_amount, date_format(orders.transaction_date, "%Y-%m") as transaction_date')
            ->groupBy('transaction_date')->get();


        // dd($orderDetail);

        $result = [];
        // Proses data dan jumlahkan berdasarkan transaction_date
        foreach ($orderDetail as $item) {
            $transactionDate = $item['transaction_date'];
            $finalAmount = (float) $item['final_amount'];

            // Jika sudah ada key untuk transaction_date, jumlahkan, jika belum, set nilai awal
            if (isset($result[$transactionDate])) {
                $result[$transactionDate] += $finalAmount;
            } else {
                $result[$transactionDate] = $finalAmount;
            }
        }

        // response
        $data = [
            'value' => [],
            // 'data' => $orderDetail->pluck(
            //     'final_amount',
            //     'transaction_date'
            // ),
            'data' => $result,
            'categories' => $periodes,
            'month_number' => $monthNumber
        ];
        return response()->json($data);
    }

    public function getAndroidGraphicByProduct(Request $req, $productId)
    {
        $lookup = '';
        $dates = [];
        $result = [];
        $query = OrderDetail::select(
            'order_details.id',
            'order_details.order_id',
            'orders.workstate_id',
            'product_id AS result_id',
            'product_name AS result_name',
            'order_details.quantity',
            'order_details.final_amount',
            'order_details.final_amount_after_quote',
            DB::raw("DATE(orders.transaction_date) AS date"),
            DB::raw("DATE_FORMAT(orders.transaction_date, '%c-%Y') AS month")
        )->join('orders', function ($join) {
            $join->on('orders.id', '=', 'order_details.order_id');
        })->where([
            ['order_details.outlet_id', $req->outlet_id],
            ['order_details.product_id', $productId],
            ['orders.workstate_id', Constant::$ORDER_PAID]
        ]);
        if ($req->has('time_range') && $req->time_range != '') {
            if ($req->time_range == Constant::$MONTHLY) {
                $lookup = 'date';
                $startDate = new DateTime();
                $i = 0;
                while ($i < 31) {
                    $date = $startDate->format('Y-m-d');
                    $dates[] = $date;
                    $startDate->sub(new DateInterval('P1D'));
                    $i++;
                }
                $dates = array_reverse($dates);
                $query = $query->whereBetween('orders.transaction_date', [
                    Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
            } else if ($req->time_range == Constant::$ANNUAL) {
                $lookup = 'month';
                $startDate = Carbon::now()->startOfMonth();
                $i = 1;
                while ($i <= 13) {
                    $date = $startDate->format('n-Y');
                    $dates[] = $date;
                    $startDate->sub(new DateInterval('P1M'));
                    $i++;
                }
                $dates = array_reverse($dates);
                $query = $query->whereBetween('orders.transaction_date', [
                    Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
            }
        }
        $data = $query->get();
        $products = $query->groupBy('result_id')->get();
        foreach ($products as $product) {
            $items = [];
            foreach ($dates as $date) {
                $amounts = $data->where($lookup, $date)->where('result_id', $product['result_id'])->pluck('final_amount_after_quote');
                array_push($items, ['date' => $date, 'amount' => array_sum($amounts->toArray())]);
            }
            array_push($result, [
                'name' => $product['result_name'],
                'items' => $items
            ]);
        }
        return response()->json($result, 200);
    }

    public function getAndroidQuantityGraphicByProduct(Request $req, $productId)
    {
        $lookup = '';
        $dates = [];
        $result = [];
        $query = OrderDetail::select(
            'order_details.id',
            'order_details.order_id',
            'orders.workstate_id',
            'product_id AS result_id',
            'product_name AS result_name',
            'order_details.quantity',
            'order_details.final_amount',
            'order_details.final_amount_after_quote',
            DB::raw("DATE(orders.transaction_date) AS date"),
            DB::raw("DATE_FORMAT(orders.transaction_date, '%c-%Y') AS month")
        )->join('orders', function ($join) {
            $join->on('orders.id', '=', 'order_details.order_id');
        })->where([
            ['order_details.outlet_id', $req->outlet_id],
            ['product_id', $productId],
            ['orders.workstate_id', Constant::$ORDER_PAID]
        ]);
        if ($req->has('time_range') && $req->time_range != '') {
            if ($req->time_range == Constant::$MONTHLY) {
                $lookup = 'date';
                $startDate = new DateTime();
                $i = 0;
                while ($i < 31) {
                    $date = $startDate->format('Y-m-d');
                    $dates[] = $date;
                    $startDate->sub(new DateInterval('P1D'));
                    $i++;
                }
                $dates = array_reverse($dates);
                $query = $query->whereBetween('orders.transaction_date', [
                    Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
            } else if ($req->time_range == Constant::$ANNUAL) {
                $lookup = 'month';
                $startDate = Carbon::now()->startOfMonth();
                $i = 1;
                while ($i <= 13) {
                    $date = $startDate->format('n-Y');
                    $dates[] = $date;
                    $startDate->sub(new DateInterval('P1M'));
                    $i++;
                }
                $dates = array_reverse($dates);
                $query = $query->whereBetween('orders.transaction_date', [
                    Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
            }
        }
        $data = $query->get();
        $products = $query->groupBy('result_id')->get();
        foreach ($products as $product) {
            $items = [];
            foreach ($dates as $date) {
                $amounts = $data->where($lookup, $date)->where('result_id', $product['result_id'])->pluck('quantity');
                array_push($items, ['date' => $date, 'amount' => array_sum($amounts->toArray())]);
            }
            array_push($result, [
                'name' => $product['result_name'],
                'items' => $items
            ]);
        }
        return response()->json($result, 200);
    }

    public function getAndroidGraphicNew(Request $req)
    {
        $lookup = '';
        $dates = [];
        $result = [];
        $query = null;
        if ($req->has('group_type') && $req->group_type != '') {
            if ($req->group_type == Constant::$PRODUCT) {
                $query = OrderDetail::select(
                    'order_details.id',
                    'order_details.order_id',
                    'orders.workstate_id',
                    'product_id AS result_id',
                    'product_name AS result_name',
                    'order_details.quantity',
                    'order_details.final_amount',
                    'order_details.final_amount_after_quote',
                    DB::raw("DATE(orders.transaction_date) AS date"),
                    DB::raw("MONTH(orders.transaction_date) AS month")
                )->join('orders', function ($join) {
                    $join->on('orders.id', '=', 'order_details.order_id');
                })->where([
                    ['order_details.outlet_id', $req->outlet_id],
                    ['orders.workstate_id', Constant::$ORDER_PAID]
                ]);
            } else if ($req->group_type == Constant::$CATEGORY) {
                $query = OrderDetail::with('product.productCategory:id,name')->select(
                    'order_details.id',
                    'order_details.order_id',
                    'orders.workstate_id',
                    DB::raw('COALESCE(product_categories.id, "") AS result_id'),
                    DB::raw('COALESCE(product_categories.name, "") AS result_name'),
                    'order_details.quantity',
                    'order_details.final_amount',
                    'order_details.final_amount_after_quote',
                    DB::raw("DATE(orders.transaction_date) AS date"),
                    DB::raw("MONTH(orders.transaction_date) AS month")
                )->join('products', function ($join) {
                    $join->on('order_details.product_id', '=', 'products.id');
                })->join('orders', function ($join) {
                    $join->on('orders.id', '=', 'order_details.order_id');
                })->join('product_categories', function ($join) {
                    $join->on('product_categories.id', '=', 'products.product_category_id');
                })->where([
                    ['order_details.outlet_id', $req->outlet_id],
                    ['orders.workstate_id', Constant::$ORDER_PAID]
                ]);
            }
        }
        if ($req->has('time_range') && $req->time_range != '') {
            if ($req->time_range == Constant::$MONTHLY) {
                $lookup = 'date';
                $startDate = new DateTime();
                $i = 0;
                while ($i < 31) {
                    $date = $startDate->format('Y-m-d');
                    $dates[] = $date;
                    $startDate->sub(new DateInterval('P1D'));
                    $i++;
                }
                $dates = array_reverse($dates);
                $query = $query->whereBetween('orders.transaction_date', [
                    Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
            } else if ($req->time_range == Constant::$ANNUAL) {
                $lookup = 'month';
                $i = 1;
                while ($i <= 12) {
                    $date = new DateTime();
                    $date->setDate(date('Y'), $i, 1);
                    $dates[] = $date->format('n');
                    $i++;
                }
                $query = $query->whereBetween('orders.transaction_date', [
                    Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
            }
        }
        $data = $query->get();
        $products = $query->groupBy('result_id')->get();
        foreach ($products as $product) {
            $items = [];
            foreach ($dates as $date) {
                $amounts = $data->where($lookup, $date)->where('result_id', $product['result_id'])->pluck('final_amount_after_quote');
                array_push($items, ['date' => $date, 'amount' => array_sum($amounts->toArray())]);
            }
            array_push($result, [
                'name' => $product['result_name'],
                'items' => $items
            ]);
        }
        return response()->json($result, 200);
    }

    public function getAndroidGraphic(Request $req)
    {
        $dates = [];
        $startDate = new DateTime();
        $i = 0;
        while ($i < 30) {
            $date = $startDate->format('Y-m-d');
            $dates[] = $date;
            $startDate->sub(new DateInterval('P1D'));
            $i++;
        }
        $result = [];
        $query = OrderDetail::select(
            'id',
            'order_id',
            'product_id',
            'product_name',
            'quantity',
            'final_amount',
            DB::raw('DATE(created_at) as date')
        )->where('outlet_id', $req->outlet_id);
        if ($req->has('time_range') && $req->time_range != '') {
            if ($req->time_range == Constant::$MONTHLY)
                $query = $query->whereBetween('created_at', [
                    Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
            else if ($req->time_range == Constant::$ANNUAL)
                $query = $query->whereBetween('created_at', [
                    Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'),
                    Carbon::now()->endOfDay()->format('Y-m-d H:i:s')
                ]);
        }
        $data = $query->get();
        $productNames = $query->select('product_id', 'product_name')->groupBy('product_id')->get();
        foreach ($dates as $date) {
            $values = $data->where('date', $date)->values()->map(function ($item) {
                return [
                    'id' => $item['product_id'],
                    'amount' => $item['final_amount']
                ];
            });
            array_push($result, [
                'date' => $date,
                'value' => $values
            ]);
        }
        return response()->json([
            'products' => $productNames,
            'result' => $result
        ], 200);
    }
}
