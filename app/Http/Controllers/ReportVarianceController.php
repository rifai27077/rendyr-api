<?php

namespace App\Http\Controllers;

use App\Models\ProductVariance;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Helpers\SellingReportHelper;
use App\Models\OnlineReseller;
use Carbon\CarbonPeriod;
use Yajra\DataTables\DataTables;

class ReportVarianceController extends Controller
{

    // Selling Report

    //====================== gross sales/Penjualan Kotor ====================

    public function grossSales(Request $req)
    {
        try {
            // Query Data

            //if 7 day
            if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay();

                $data = Order::selectRaw('
                      sum(order_details.final_amount) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
                // $data = OrderDetail::whereBetween('created_at', [$dateEnd, $dateStart])->where('outlet_id', $req->outlet_id)
                //     ->sum("total_amount");
                $data = Order::selectRaw('
                sum(order_details.final_amount) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.final_amount) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();

                return response()->json($data);
            }
            // if last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.final_amount) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();

                return response()->json($data);
            }
            // if this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.final_amount) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            } else if ($req->date_type == "custom") {

                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                sum(order_details.final_amount) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            }

            // Return JSON

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function grossSalesCommission(Request $req)
    {
        try {
            // Query Data

            //if 7 day
            if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay();

                $data = Order::selectRaw('
                      sum(order_details.total_amount - (order_details.commission_amount*order_details.quantity)) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
                // $data = OrderDetail::whereBetween('created_at', [$dateEnd, $dateStart])->where('outlet_id', $req->outlet_id)
                //     ->sum("total_amount");
                $data = Order::selectRaw('
                sum(order_details.total_amount - (order_details.commission_amount*order_details.quantity)) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.total_amount - (order_details.commission_amount*order_details.quantity)) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();

                return response()->json($data);
            }
            // if last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.total_amount - (order_details.commission_amount*order_details.quantity)) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();

                return response()->json($data);
            }
            // if this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.total_amount - (order_details.commission_amount*order_details.quantity)) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            } else if ($req->date_type == "custom") {

                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                sum(order_details.total_amount - (order_details.commission_amount*order_details.quantity)) as total_amount')
                    ->where('order_details.outlet_id', $req->outlet_id)
                    ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                    ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->where('orders.workstate_id', 2)
                    ->get();
                return response()->json($data);
            }

            // Return JSON

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function profitSales(Request $req)
    {
        try {
            // Query Data

            //if 7 day
            if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay();

                $data = DB::select("SELECT

                    (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba


                  FROM order_details as o
                  WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
                  LEFT JOIN products as p ON o.product_id = p.id
                  LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
                  LEFT JOIN po ON po.product_material_id = pxm.product_material_id
                  LEFT JOIN suppliers as s ON s.id = po.supplier_id
                  ");
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
                // $data = OrderDetail::whereBetween('created_at', [$dateEnd, $dateStart])->where('outlet_id', $req->outlet_id)
                //     ->sum("total_amount");
                $data = DB::select("SELECT

                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba


              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              ");
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT

                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba


              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              ");

                return response()->json($data);
            }
            // if last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT

                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba


              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              ");

                return response()->json($data);
            }
            // if this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT

                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba


              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              ");
                return response()->json($data);
            } else if ($req->date_type == "custom") {

                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = DB::select("SELECT

                    (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba


                  FROM order_details as o
                  WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
                  LEFT JOIN products as p ON o.product_id = p.id
                  LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
                  LEFT JOIN po ON po.product_material_id = pxm.product_material_id
                  LEFT JOIN suppliers as s ON s.id = po.supplier_id
                  ");
                return response()->json($data);
            }

            // Return JSON

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // ====================== Selling Product ===================

    public function sellingIndex(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.tax_amount) as tax_amount,
                    sum(order_details.final_amount) as total_amount,
                    sum(order_details.total_amount) as total,
                    sum( order_details.quantity) as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_names')
                    ->get();


                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] == 0) {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    } else {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {

                        $dataName = explode("#", $data->product_names);
                        $name = $dataName[0];
                        return $name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount =  number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total', function ($data) {
                        $amount =  number_format($data->total);
                        return $amount;
                    })
                    ->addColumn('tax_amount', function ($data) {
                        $amount =  number_format($data->tax_amount);
                        return $amount;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =   number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // Where this days
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.tax_amount) as tax_amount,
                    sum(order_details.final_amount) as total_amount,
                    sum(order_details.total_amount) as total,
                    sum( order_details.quantity) as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_names')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] == 0) {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    } else {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {

                        $dataName = explode("#", $data->product_names);
                        $name = $dataName[0];
                        return $name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount =  number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total', function ($data) {
                        $amount =  number_format($data->total);
                        return $amount;
                    })
                    ->addColumn('tax_amount', function ($data) {
                        $amount =  number_format($data->tax_amount);
                        return $amount;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =   number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            } else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.tax_amount) as tax_amount,
                    sum(order_details.final_amount) as total_amount,
                    sum(order_details.total_amount) as total,
                    sum( order_details.quantity) as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_names')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] == 0) {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    } else {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {

                        $dataName = explode("#", $data->product_names);
                        $name = $dataName[0];
                        return $name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount =  number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total', function ($data) {
                        $amount =  number_format($data->total);
                        return $amount;
                    })
                    ->addColumn('tax_amount', function ($data) {
                        $amount =  number_format($data->tax_amount);
                        return $amount;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =   number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.tax_amount) as tax_amount,
                    sum(order_details.final_amount) as total_amount,
                    sum(order_details.total_amount) as total,
                    sum( order_details.quantity) as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_names')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] == 0) {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    } else {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {

                        $dataName = explode("#", $data->product_names);
                        $name = $dataName[0];
                        return $name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount =  number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total', function ($data) {
                        $amount =  number_format($data->total);
                        return $amount;
                    })
                    ->addColumn('tax_amount', function ($data) {
                        $amount =  number_format($data->tax_amount);
                        return $amount;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =   number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.tax_amount) as tax_amount,
                    sum(order_details.final_amount) as total_amount,
                    sum(order_details.total_amount) as total,
                    sum( order_details.quantity) as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_names')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] == 0) {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    } else {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {

                        $dataName = explode("#", $data->product_names);
                        $name = $dataName[0];
                        return $name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount =  number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total', function ($data) {
                        $amount =  number_format($data->total);
                        return $amount;
                    })
                    ->addColumn('tax_amount', function ($data) {
                        $amount =  number_format($data->tax_amount);
                        return $amount;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =   number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.tax_amount) as tax_amount,
                    sum(order_details.final_amount) as total_amount,
                    sum(order_details.total_amount) as total,
                    sum( order_details.quantity) as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_names')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] == 0) {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    } else {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {

                        $dataName = explode("#", $data->product_names);
                        $name = $dataName[0];
                        return $name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        return $data->amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total', function ($data) {
                        $amount =  number_format($data->total);
                        return $amount;
                    })
                    ->addColumn('tax_amount', function ($data) {
                        $amount =  number_format($data->tax_amount);
                        return $amount;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }

    // ====================== Selling Product Detail for commission ===================

    public function sellingIndexCommission(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    order_details.product_name  as product_name,
                    order_details.commission_amount  as commission_amount,
                    order_details.online_reseller_id  as online_reseller_id,
                    order_details.tax_amount  as tax_amount,
                    product_categories.name     as product_category_name,
                    order_details.product_variance_id   as variance,
    
                    (order_details.total_amount / order_details.quantity) as amount,
                    order_details.total_amount - (order_details.commission_amount*order_details.quantity) as total_amount,
                    order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('amount', function ($data) {
                        if ($data->commission_amount != 0) {
                            $amount = $data->amount - $data->commission_amount;
                        } else {
                            $amount = $data->amount;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('tax_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->addColumn('online_reseller_name', function ($data) {
                        if ($data->online_reseller_id != 0) {
                            $name = OnlineReseller::find($data->online_reseller_id);
                            $name = $name->name;
                        } else {
                            $name = "";
                        }
                        return $name;
                    })
                    ->addColumn('final_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }

                        $dataAmount =  number_format($data->total_amount + $amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // Where this days
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                order_details.commission_amount  as commission_amount,
                order_details.online_reseller_id  as online_reseller_id,
                order_details.tax_amount  as tax_amount,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,

                (order_details.total_amount / order_details.quantity) as amount,
                order_details.total_amount - (order_details.commission_amount*order_details.quantity) as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('amount', function ($data) {
                        if ($data->commission_amount != 0) {
                            $amount = $data->amount - $data->commission_amount;
                        } else {
                            $amount = $data->amount;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('tax_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->addColumn('online_reseller_name', function ($data) {
                        if ($data->online_reseller_id != 0) {
                            $name = OnlineReseller::find($data->online_reseller_id);
                            $name = $name->name;
                        } else {
                            $name = "";
                        }
                        return $name;
                    })
                    ->addColumn('final_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }

                        $dataAmount =  number_format($data->total_amount + $amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            } else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                order_details.commission_amount  as commission_amount,
                order_details.online_reseller_id  as online_reseller_id,
                order_details.tax_amount  as tax_amount,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,

                (order_details.total_amount / order_details.quantity) as amount,
                order_details.total_amount - (order_details.commission_amount*order_details.quantity) as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('amount', function ($data) {
                        if ($data->commission_amount != 0) {
                            $amount = $data->amount - $data->commission_amount;
                        } else {
                            $amount = $data->amount;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('tax_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->addColumn('online_reseller_name', function ($data) {
                        if ($data->online_reseller_id != 0) {
                            $name = OnlineReseller::find($data->online_reseller_id);
                            $name = $name->name;
                        } else {
                            $name = "";
                        }
                        return $name;
                    })
                    ->addColumn('final_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }

                        $dataAmount =  number_format($data->total_amount + $amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                order_details.commission_amount  as commission_amount,
                order_details.online_reseller_id  as online_reseller_id,
                order_details.tax_amount  as tax_amount,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,

                (order_details.total_amount / order_details.quantity) as amount,
                order_details.total_amount - (order_details.commission_amount*order_details.quantity) as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('amount', function ($data) {
                        if ($data->commission_amount != 0) {
                            $amount = $data->amount - $data->commission_amount;
                        } else {
                            $amount = $data->amount;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('tax_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->addColumn('online_reseller_name', function ($data) {
                        if ($data->online_reseller_id != 0) {
                            $name = OnlineReseller::find($data->online_reseller_id);
                            $name = $name->name;
                        } else {
                            $name = "";
                        }
                        return $name;
                    })
                    ->addColumn('final_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }

                        $dataAmount =  number_format($data->total_amount + $amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                order_details.commission_amount  as commission_amount,
                order_details.online_reseller_id  as online_reseller_id,
                order_details.tax_amount  as tax_amount,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,

                (order_details.total_amount / order_details.quantity) as amount,
                order_details.total_amount - (order_details.commission_amount*order_details.quantity) as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('amount', function ($data) {
                        if ($data->commission_amount != 0) {
                            $amount = $data->amount - $data->commission_amount;
                        } else {
                            $amount = $data->amount;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('tax_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->addColumn('online_reseller_name', function ($data) {
                        if ($data->online_reseller_id != 0) {
                            $name = OnlineReseller::find($data->online_reseller_id);
                            $name = $name->name;
                        } else {
                            $name = "";
                        }
                        return $name;
                    })
                    ->addColumn('final_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }

                        $dataAmount =  number_format($data->total_amount + $amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                order_details.commission_amount  as commission_amount,
                order_details.online_reseller_id  as online_reseller_id,
                order_details.tax_amount  as tax_amount,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,

                (order_details.total_amount / order_details.quantity) as amount,
                order_details.total_amount - (order_details.commission_amount*order_details.quantity) as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('amount', function ($data) {
                        if ($data->commission_amount != 0) {
                            $amount = $data->amount - $data->commission_amount;
                        } else {
                            $amount = $data->amount;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('tax_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }
                        return number_format($amount);
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->addColumn('online_reseller_name', function ($data) {
                        if ($data->online_reseller_id != 0) {
                            $name = OnlineReseller::find($data->online_reseller_id);
                            $name = $name->name;
                        } else {
                            $name = "";
                        }
                        return $name;
                    })
                    ->addColumn('final_amount', function ($data) {
                        if ($data->tax_amount != 0) {
                            $amount = $data->total_amount - ($data->commission_amount * $data->quantity);
                            $amount = $amount * 11 / 100;
                        } else {
                            $amount = 0;
                        }

                        $dataAmount =  number_format($data->total_amount + $amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }

    // ====================== Selling Product Detail  ===================

    public function sellingProductDetail(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,
                order_details.final_amount as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // Where this days
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,
                order_details.final_amount as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            } else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,
                order_details.final_amount as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,
                order_details.final_amount as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,
                order_details.final_amount as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('

                orders.transaction_date     as created_at,
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,
                order_details.final_amount as total_amount,
                order_details.quantity as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->get();

                for ($a = 0; $a < count($data); $a++) {
                    if ($data[$a]["variance"] != 0) {
                        $variance = ProductVariance::where('id', $data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    } else {
                        $data[$a]["variance"] = $data[$a]["variance"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y H:i ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if ($data->variance != 0) {
                            return $data->product_name . " (" . $data->varianceName . ")";
                        } else {
                            return $data->product_name;
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    //
                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }
    // ====================== Selling COGS  ===================

    public function sellingCogs(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = DB::select("SELECT
                    o.product_name,pc.name as kategori,
                    IFNULL(po.unit_price,0) as harga_beli,
                    IFNULL(p.sales_price,0) as harga_jual,
                    SUM(IFNULL(o.quantity,0)) as terjual,
                    (IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as modal,
                    (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0))) as omset,
                    (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba,
                    s.name as supplier

                  FROM order_details as o
                  LEFT JOIN products as p ON o.product_id = p.id
                  LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
                  LEFT JOIN po ON po.product_material_id = pxm.product_material_id
                  LEFT JOIN suppliers as s ON s.id = po.supplier_id
                  WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->id
                  GROUP BY o.product_id");

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('category', function ($data) {
                        return $data->kategori;
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier;
                    })
                    ->addColumn('unit_price', function ($data) {
                        $unit_price = number_format($data->harga_beli);
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {

                        $sales_price =  number_format($data->harga_jual);
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =  number_format($data->modal);
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =  number_format($data->omset);
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =  number_format($data->laba);
                        return $laba;
                    })

                    ->make(true);
            }
            // Where this days
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT
                o.product_name,pc.name as kategori,
                IFNULL(po.unit_price,0) as harga_beli,
                IFNULL(p.sales_price,0) as harga_jual,
                SUM(IFNULL(o.quantity,0)) as terjual,
                (IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as modal,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0))) as omset,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba,
                s.name as supplier

              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              GROUP BY o.product_id");

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('category', function ($data) {
                        return $data->kategori;
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier;
                    })
                    ->addColumn('unit_price', function ($data) {
                        $unit_price = number_format($data->harga_beli);
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {

                        $sales_price =  number_format($data->harga_jual);
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =  number_format($data->modal);
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =  number_format($data->omset);
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =  number_format($data->laba);
                        return $laba;
                    })

                    ->make(true);
            } else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT
                o.product_name,pc.name as kategori,
                IFNULL(po.unit_price,0) as harga_beli,
                IFNULL(p.sales_price,0) as harga_jual,
                SUM(IFNULL(o.quantity,0)) as terjual,
                (IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as modal,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0))) as omset,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba,
                s.name as supplier

              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              GROUP BY o.product_id");

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('category', function ($data) {
                        return $data->kategori;
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier;
                    })
                    ->addColumn('unit_price', function ($data) {
                        $unit_price = number_format($data->harga_beli);
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {

                        $sales_price =  number_format($data->harga_jual);
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =  number_format($data->modal);
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =  number_format($data->omset);
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =  number_format($data->laba);
                        return $laba;
                    })

                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT
                o.product_name,pc.name as kategori,
                IFNULL(po.unit_price,0) as harga_beli,
                IFNULL(p.sales_price,0) as harga_jual,
                SUM(IFNULL(o.quantity,0)) as terjual,
                (IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as modal,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0))) as omset,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba,
                s.name as supplier

              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              GROUP BY o.product_id");

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('category', function ($data) {
                        return $data->kategori;
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier;
                    })
                    ->addColumn('unit_price', function ($data) {
                        $unit_price =  number_format($data->harga_beli);
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {

                        $sales_price =   number_format($data->harga_jual);
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =   number_format($data->modal);
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =   number_format($data->omset);
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =   number_format($data->laba);
                        return $laba;
                    })

                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT
                    o.product_name,pc.name as kategori,
                    IFNULL(po.unit_price,0) as harga_beli,
                    IFNULL(p.sales_price,0) as harga_jual,
                    SUM(IFNULL(o.quantity,0)) as terjual,
                    (IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as modal,
                    (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0))) as omset,
                    (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba,
                    s.name as supplier

                  FROM order_details as o
                  WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->id
                  LEFT JOIN products as p ON o.product_id = p.id
                  LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
                  LEFT JOIN po ON po.product_material_id = pxm.product_material_id
                  LEFT JOIN suppliers as s ON s.id = po.supplier_id
                  GROUP BY o.product_id");

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('category', function ($data) {
                        return $data->kategori;
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier;
                    })
                    ->addColumn('unit_price', function ($data) {
                        $unit_price =  number_format($data->harga_beli);
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {

                        $sales_price =   number_format($data->harga_jual);
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =   number_format($data->modal);
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =   number_format($data->omset);
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =   number_format($data->laba);
                        return $laba;
                    })

                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = DB::select("SELECT
                o.product_name,pc.name as kategori,
                IFNULL(po.unit_price,0) as harga_beli,
                IFNULL(p.sales_price,0) as harga_jual,
                SUM(IFNULL(o.quantity,0)) as terjual,
                (IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as modal,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0))) as omset,
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba,
                s.name as supplier

              FROM order_details as o
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->id
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id
              LEFT JOIN suppliers as s ON s.id = po.supplier_id
              GROUP BY o.product_id");

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('category', function ($data) {
                        return $data->kategori;
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier;
                    })
                    ->addColumn('unit_price', function ($data) {
                        $unit_price =  number_format($data->harga_beli);
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {

                        $sales_price =   number_format($data->harga_jual);
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =   number_format($data->modal);
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =   number_format($data->omset);
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =   number_format($data->laba);
                        return $laba;
                    })

                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }


    // ====================== Selling Order ===================

    public function sellingOrder(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                    orders.id                   as nameDetail,
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    orders.id                   as order_id,
                    orders.customer_name        as name,
                    sum(order_details.quantity) as quantity,
                    payment_methods.name        as payment_method,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('orders.id')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order_id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('payment_method', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('qunatity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.id                   as nameDetail,
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    orders.id                   as order_id,
                    orders.customer_name        as name,
                    sum(order_details.quantity) as quantity,
                    payment_methods.name        as payment_method,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('orders.id')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order_id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('payment_method', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('qunatity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.id                   as nameDetail,
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    orders.id                   as order_id,
                    orders.customer_name        as name,
                    sum(order_details.quantity) as quantity,
                    payment_methods.name        as payment_method,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('orders.id')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order_id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('payment_method', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('qunatity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.id                   as nameDetail,
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    orders.id                   as order_id,
                    orders.customer_name        as name,
                    sum(order_details.quantity) as quantity,
                    payment_methods.name        as payment_method,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('orders.id')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order_id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('payment_method', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('qunatity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.id                   as nameDetail,
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    orders.id                   as order_id,
                    orders.customer_name        as name,
                    sum(order_details.quantity) as quantity,
                    payment_methods.name        as payment_method,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('orders.id')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order_id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('payment_method', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('qunatity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.id                   as nameDetail,
                    orders.transaction_date     as created_at,
                    orders.order_type_name      as order_type_name,
                    orders.id                   as order_id,
                    orders.customer_name        as name,
                    sum(order_details.quantity) as quantity,
                    payment_methods.name        as payment_method,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('orders.id')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order_id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('payment_method', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('qunatity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }
    // ====================== Selling category ===================

    public function sellingCategory(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                    product_categories.name         as nameDetail,
                    product_categories.id           as order_id,
                    sum(order_details.quantity)     as quantity,
                    product_categories.name         as product_category_name,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_categories.name')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->make(true);
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    product_categories.name         as nameDetail,
                    product_categories.id           as order_id,
                    sum(order_details.quantity)     as quantity,
                    product_categories.name         as product_category_name,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_categories.name')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->make(true);
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    product_categories.name         as nameDetail,
                    product_categories.id           as order_id,
                    sum(order_details.quantity)     as quantity,
                    product_categories.name         as product_category_name,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_categories.name')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                product_categories.name         as nameDetail,
                product_categories.id           as order_id,
                sum(order_details.quantity)     as quantity,
                product_categories.name         as product_category_name,
                sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_categories.name')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    product_categories.name         as nameDetail,
                    product_categories.id           as order_id,
                    sum(order_details.quantity)     as quantity,
                    product_categories.name         as product_category_name,
                    sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_categories.name')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                product_categories.name         as nameDetail,
                product_categories.id           as order_id,
                sum(order_details.quantity)     as quantity,
                product_categories.name         as product_category_name,
                sum(order_details.final_amount) as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('product_categories.name')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })
                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }
    // ====================== Selling ordertype ===================

    public function sellingOrderType(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                    orders.order_type_name              as nameDetail,
                    orders.order_type_id                as order_id,
                    orders.order_type_name              as order_type_name,
                    sum(order_details.final_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('orders.order_type_name')
                    ->get();

                dd($data);

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.order_type_name              as nameDetail,
                    orders.order_type_id                as order_id,
                    orders.order_type_name              as order_type_name,
                    sum(order_details.final_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('orders.order_type_name')
                    ->get();

                dd($data);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.order_type_name              as nameDetail,
                    orders.order_type_id                as order_id,
                    orders.order_type_name              as order_type_name,
                    sum(order_details.final_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('orders.order_type_name')
                    ->get();

                dd($data);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.order_type_name              as nameDetail,
                    orders.order_type_id                as order_id,
                    orders.order_type_name              as order_type_name,
                    sum(order_details.final_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('orders.order_type_name')
                    ->get();

                dd($data);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.order_type_name              as nameDetail,
                    orders.order_type_id                as order_id,
                    orders.order_type_name              as order_type_name,
                    sum(order_details.final_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('orders.order_type_name')
                    ->get();

                dd($data);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.order_type_name              as nameDetail,
                    orders.order_type_id                as order_id,
                    orders.order_type_name              as order_type_name,
                    sum(order_details.final_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->groupBy('orders.order_type_name')
                    ->get();

                dd($data);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }

    // ====================== Selling payment Type ===================

    public function sellingPayment(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = Order::selectRaw('
                    payment_methods.name                as nameDetail,
                    payment_methods.id                  as order_id,
                    sum(order_details.quantity)         as quantity,
                    payment_methods.name                as payment_method,
                    sum(order_details.final_amount)     as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    payment_methods.name                as nameDetail,
                    payment_methods.id                  as order_id,
                    sum(order_details.quantity)         as quantity,
                    payment_methods.name                as payment_method,
                    sum(order_details.final_amount)     as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    payment_methods.name                as nameDetail,
                    payment_methods.id                  as order_id,
                    sum(order_details.quantity)         as quantity,
                    payment_methods.name                as payment_method,
                    sum(order_details.final_amount)     as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    payment_methods.name                as nameDetail,
                    payment_methods.id                  as order_id,
                    sum(order_details.quantity)         as quantity,
                    payment_methods.name                as payment_method,
                    sum(order_details.final_amount)     as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    payment_methods.name                as nameDetail,
                    payment_methods.id                  as order_id,
                    sum(order_details.quantity)         as quantity,
                    payment_methods.name                as payment_method,
                    sum(order_details.final_amount)     as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                payment_methods.name                as nameDetail,
                payment_methods.id                  as order_id,
                sum(order_details.quantity)         as quantity,
                payment_methods.name                as payment_method,
                sum(order_details.final_amount)     as total_amount')

                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->where('orders.workstate_id', 2)
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments', 'payments.order_id', '=', 'orders.id')
                    ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id', 'ASC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nameDetail', function ($data) {
                        return $data->nameDetail;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->payment_method;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  number_format($data->total_amount);
                        return $dataAmount;
                    })

                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }

    //================= chart by product ===================
    public function productChart(Request $req)
    {
        // need date_type
        /**
         * days = 7 lasts day
         * thisMonth
         * lastMonth
         * yer
         */

        //  need outlet id from variable $outlet_id in view selling-report.php


        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('concat(order_details.product_name,"#",order_details.product_variance_id) as product_names,SUM(order_details.final_amount) as total,order_details.product_variance_id')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])->where('orders.outlet_id', $req->id)
                ->where('orders.workstate_id', 2)
                ->groupBy('product_names')
                ->get();
            // $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(final_amount) as total,product_variance_id')
            //     ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
            //     ->groupBy('product_names')
            //     ->get();
            for ($a = 0; $a < count($data); $a++) {
                if ($data[$a]['product_variance_id'] != 0) {
                    $dataVariance = ProductVariance::where('id', $data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0] . "(" . $dataVariance[0]['name'] . ")";
                } else {
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(final_amount) as total,product_variance_id')
            //     ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
            //     ->groupBy('product_names')
            //     ->get();

            $data = Order::selectRaw('concat(order_details.product_name,"#",order_details.product_variance_id) as product_names,SUM(order_details.final_amount) as total,order_details.product_variance_id')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])->where('orders.outlet_id', $req->id)
                ->where('orders.workstate_id', 2)
                ->groupBy('product_names')
                ->get();

            for ($a = 0; $a < count($data); $a++) {
                if ($data[$a]['product_variance_id'] != 0) {
                    $dataVariance = ProductVariance::where('id', $data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0] . "(" . $dataVariance[0]['name'] . ")";
                } else {
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(final_amount) as total,product_variance_id')
            //     ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
            //     ->groupBy('product_names')
            //     ->get();

            $data = Order::selectRaw('concat(order_details.product_name,"#",order_details.product_variance_id) as product_names,SUM(order_details.final_amount) as total,order_details.product_variance_id')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])->where('orders.outlet_id', $req->id)
                ->where('orders.workstate_id', 2)
                ->groupBy('product_names')
                ->get();

            for ($a = 0; $a < count($data); $a++) {
                if ($data[$a]['product_variance_id'] != 0) {
                    $dataVariance = ProductVariance::where('id', $data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0] . "(" . $dataVariance[0]['name'] . ")";
                } else {
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(final_amount) as total,product_variance_id')
            //     ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
            //     ->groupBy('product_names')
            //     ->get();

            $data = Order::selectRaw('concat(order_details.product_name,"#",order_details.product_variance_id) as product_names,SUM(order_details.final_amount) as total,order_details.product_variance_id')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])->where('orders.outlet_id', $req->id)
                ->where('orders.workstate_id', 2)
                ->groupBy('product_names')
                ->get();

            for ($a = 0; $a < count($data); $a++) {
                if ($data[$a]['product_variance_id'] != 0) {
                    $dataVariance = ProductVariance::where('id', $data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0] . "(" . $dataVariance[0]['name'] . ")";
                } else {
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(final_amount) as total,product_variance_id')
            //     ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
            //     ->groupBy('product_names')
            //     ->get();

            $data = Order::selectRaw('concat(order_details.product_name,"#",order_details.product_variance_id) as product_names,SUM(order_details.final_amount) as total,order_details.product_variance_id')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])->where('orders.outlet_id', $req->id)
                ->where('orders.workstate_id', 2)
                ->groupBy('product_names')
                ->get();

            for ($a = 0; $a < count($data); $a++) {
                if ($data[$a]['product_variance_id'] != 0) {
                    $dataVariance = ProductVariance::where('id', $data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0] . "(" . $dataVariance[0]['name'] . ")";
                } else {
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            // $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(final_amount) as total,product_variance_id')
            //     ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
            //     ->groupBy('product_names')
            //     ->get();

            $data = Order::selectRaw('concat(order_details.product_name,"#",order_details.product_variance_id) as product_names,SUM(order_details.final_amount) as total,order_details.product_variance_id')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])->where('orders.outlet_id', $req->id)
                ->where('orders.workstate_id', 2)
                ->groupBy('product_names')
                ->get();

            for ($a = 0; $a < count($data); $a++) {
                if ($data[$a]['product_variance_id'] != 0) {
                    $dataVariance = ProductVariance::where('id', $data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0] . "(" . $dataVariance[0]['name'] . ")";
                } else {
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total,product_variance_id')
            //     ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
            //     ->groupBy('product_id')
            //     ->get();

            $data = Order::selectRaw('concat(order_details.product_name,"#",order_details.product_variance_id) as product_names,SUM(order_details.final_amount) as total,order_details.product_variance_id')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])->where('orders.outlet_id', $req->id)
                ->where('orders.workstate_id', 2)
                ->groupBy('product_names')
                ->get();

            for ($a = 0; $a < count($data); $a++) {
                if ($data[$a]['product_variance_id'] != 0) {
                    $dataVariance = ProductVariance::where('id', $data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0] . "(" . $dataVariance[0]['name'] . ")";
                } else {
                    $productName = explode("#", $data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        }

        return response()->json($data);
    }

    //================= chart by product today ===================
    public function productChartToday(Request $req)
    {

        try {
            if ($req->date_type == "thisDay") {
                // Query Data
                $orderDetail = OrderDetail::whereDate('created_at', Carbon::today())->first();

                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');

                if ($orderDetail) {
                    $dateStart = Carbon::parse($orderDetail->created_at)->format('Y-m-d H:i:s');
                }

                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = OrderDetail::whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id);
                $data = $data->selectRaw('concat(product_name,"#",product_variance_id) as product_names, product_name, final_amount, product_id, product_variance_id ,HOUR(created_at) as hour')
                    ->orderBy('hour')->orderBy('product_id')
                    ->get();

                foreach ($data as $val) {
                    $val['final_amount'] = round($val['final_amount']);
                }

                $categories = $data->pluck('hour')->toArray();
                $categories = array_unique($categories);
            } else if ($req->date_type == "yesterday") {
                // Query Data
                $orderDetail = OrderDetail::whereDate('created_at', Carbon::today()->subDay())->first();

                $dateStart = Carbon::now()->subDay()->startOfDay()->format('Y-m-d H:i:s');
                if ($orderDetail) {
                    $dateStart = Carbon::parse($orderDetail->created_at)->format('Y-m-d H:i:s');
                }
                $dateEnd = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');

                $data = OrderDetail::whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id);
                $data = $data->selectRaw('concat(product_name,"#",product_variance_id) as product_names, product_name, final_amount, product_id, product_variance_id ,HOUR(created_at) as hour')
                    ->orderBy('hour')->orderBy('product_id')
                    ->get();

                foreach ($data as $val) {
                    $val['final_amount'] = round($val['final_amount']);
                }

                $categories = $data->pluck('hour')->toArray();
                $categories = array_unique($categories);
            }

            return ['data' => $data, 'categories' => $categories, 'categories2' => $data->pluck('hour')];
            // return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    //================= chart by orderType ===================
    public function orderTypeChart(Request $req)
    {
        // need date_type
        /**
         * days = 7 lasts day
         * thisMonth
         * lastMonth
         * yer
         */

        //  need outlet id from variable $outlet_id in view selling-report.php


        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.final_amount)   as total_amount')
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.final_amount)   as total_amount')
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.final_amount)   as total_amount')
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.final_amount)   as total_amount')
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.final_amount)   as total_amount')
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.final_amount)   as total_amount')
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->groupBy('orders.order_type_name')
                ->get();
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.final_amount)   as total_amount')
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->groupBy('orders.order_type_name')
                ->get();
        }

        return response()->json($data);
    }

    //================= chart by category ===================
    public function categoryChart(Request $req)
    {
        // need date_type
        /**
         * days = 7 lasts day
         * thisMonth
         * lastMonth
         * yer
         */

        //  need outlet id from variable $outlet_id in view selling-report.php


        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.final_amount) as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.final_amount) as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.final_amount) as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.final_amount) as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.final_amount) as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.final_amount) as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->groupBy('product_categories.name')
                ->get();
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.final_amount) as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->groupBy('product_categories.name')
                ->get();
        }

        return response()->json($data);
    }

    //================= chart by Order ===================
    public function orderChart(Request $req)
    {
        // need date_type
        /**
         * days = 7 lasts day
         * thisMonth
         * lastMonth
         * yer
         */

        //  need outlet id from variable $outlet_id in view selling-report.php
        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('date(order_details.created_at) as transaction_date, SUM(order_details.final_amount) as total')
                ->where('order_details.outlet_id', $req->id)
                // ->where('orders.workstate_id', 2)
                ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'orders.id', '=', 'order_details.id')
                ->groupBy(DB::raw('date(order_details.created_at)'))
                ->orderBy('order_details.created_at', 'ASC')
                ->get();
            // dd($data);

            return response()->json($data);
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.final_amount) as total')
            //     ->where('order_details.outlet_id', $req->id)
            //     ->where('orders.workstate_id', 2)
            //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            //     ->groupBy(DB::raw('date(order_details.updated_at)'))
            //     ->orderBy('order_details.updated_at', 'ASC')
            //     ->get();

            $data = Order::selectRaw('date(order_details.created_at) as transaction_date, SUM(order_details.final_amount) as total')
                ->where('order_details.outlet_id', $req->id)
                // ->where('orders.workstate_id', 2)
                ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'orders.id', '=', 'order_details.id')
                ->groupBy(DB::raw('date(order_details.created_at)'))
                ->orderBy('order_details.created_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.final_amount) as total')
            //     ->where('order_details.outlet_id', $req->id)
            //     ->where('orders.workstate_id', 2)
            //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            //     ->groupBy(DB::raw('date(order_details.updated_at)'))
            //     ->orderBy('order_details.updated_at', 'ASC')
            //     ->get();

            $data = Order::selectRaw('date(order_details.created_at) as transaction_date, SUM(order_details.final_amount) as total')
                ->where('order_details.outlet_id', $req->id)
                // ->where('orders.workstate_id', 2)
                ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'orders.id', '=', 'order_details.id')
                ->groupBy(DB::raw('date(order_details.created_at)'))
                ->orderBy('order_details.created_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.final_amount) as total')
            //     ->where('order_details.outlet_id', $req->id)
            //     ->where('orders.workstate_id', 2)
            //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            //     ->groupBy(DB::raw('date(order_details.updated_at)'))
            //     ->orderBy('order_details.updated_at', 'ASC')
            //     ->get();

            $data = Order::selectRaw('date(order_details.created_at) as transaction_date, SUM(order_details.final_amount) as total')
                ->where('order_details.outlet_id', $req->id)
                // ->where('orders.workstate_id', 2)
                ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'orders.id', '=', 'order_details.id')
                ->groupBy(DB::raw('date(order_details.created_at)'))
                ->orderBy('order_details.created_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.final_amount) as total')
            //     ->where('order_details.outlet_id', $req->id)
            //     ->where('orders.workstate_id', 2)
            //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            //     ->groupBy(DB::raw('date(order_details.updated_at)'))
            //     ->orderBy('order_details.updated_at', 'ASC')
            //     ->get();

            $data = Order::selectRaw('date(order_details.created_at) as transaction_date, SUM(order_details.final_amount) as total')
                ->where('order_details.outlet_id', $req->id)
                // ->where('orders.workstate_id', 2)
                ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'orders.id', '=', 'order_details.id')
                ->groupBy(DB::raw('date(order_details.created_at)'))
                ->orderBy('order_details.created_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            // $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.final_amount) as total')
            //     ->where('order_details.outlet_id', $req->id)
            //     ->where('orders.workstate_id', 2)
            //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            //     ->groupBy(DB::raw('date(order_details.updated_at)'))
            //     ->orderBy('order_details.updated_at', 'ASC')
            //     ->get();

            $data = Order::selectRaw('date(order_details.created_at) as transaction_date, SUM(order_details.final_amount) as total')
                ->where('order_details.outlet_id', $req->id)
                // ->where('orders.workstate_id', 2)
                ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'orders.id', '=', 'order_details.id')
                ->groupBy(DB::raw('date(order_details.created_at)'))
                ->orderBy('order_details.created_at', 'ASC')
                ->get();

            return response()->json($data);
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            // $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.final_amount) as total')
            //     ->where('order_details.outlet_id', $req->id)
            //     ->where('orders.workstate_id', 2)
            //     ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            //     ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            //     ->groupBy(DB::raw('date(order_details.updated_at)'))
            //     ->orderBy('order_details.updated_at', 'ASC')
            //     ->get();

            $data = Order::selectRaw('date(order_details.created_at) as transaction_date, SUM(order_details.final_amount) as total')
                ->where('order_details.outlet_id', $req->id)
                // ->where('orders.workstate_id', 2)
                ->whereBetween('order_details.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'orders.id', '=', 'order_details.id')
                ->groupBy(DB::raw('date(order_details.created_at)'))
                ->orderBy('order_details.created_at', 'ASC')
                ->get();

            return response()->json($data);
        }
    }

    //================= chart by Order ===================
    public function paymentChart(Request $req)
    {
        // need date_type
        /**
         * days = 7 lasts day
         * thisMonth
         * lastMonth
         * yer
         */

        //  need outlet id from variable $outlet_id in view selling-report.php
        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.final_amount)   as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.final_amount)   as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            payment_methods.name              as payment_method,
            sum(order_details.final_amount)   as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.final_amount)   as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.final_amount)   as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.final_amount)   as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id', 'ASC')
                ->get();

            return response()->json($data);
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.final_amount)   as total_amount')

                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id', 'ASC')
                ->get();

            return response()->json($data);
        }
    }


    // Get Aggregates Value From Expense Category
    public function getAggregateValue(Request $req)
    {
        try {

            // Get Top And Bottom Product From Helper
            $aggregate = SellingReportHelper::getMaxOrMinProduct(
                $req->date_type,
                $req->dateStart,
                $req->dateEnd,
                $req->outlet_id
            );

            // Return Response JSON
            return response()->json($aggregate);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function detailOrder(Request $req)
    {
        try {

            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
            }

            $data = Order::selectRaw('

                    payments.payment_code          as code,
                    order_details.product_name     as name,
                    order_details.quantity         as quantity,
                    order_details.final_amount     as amount')
                ->where('orders.outlet_id', $req->outlet_id)
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->where('orders.id', $req->id)->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('code', function ($data) {
                    return $data->code;
                })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('quantity', function ($data) {
                    return $data->quantity;
                })
                ->addColumn('amount', function ($data) {
                    $dataAmount =   number_format($data->amount);
                    return $dataAmount;
                })
                //
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    public function detailOrderType(Request $req)
    {
        try {

            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
            }
            $data = Order::selectRaw('
            payments.payment_code          as code,
            order_details.product_name     as name,
            order_details.quantity         as quantity,
            order_details.final_amount     as amount')
                ->where('orders.outlet_id', $req->outlet_id)
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])
                ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.order_type_id', $req->id)
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('code', function ($data) {
                    return $data->code;
                })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('quantity', function ($data) {
                    return $data->quantity;
                })
                ->addColumn('amount', function ($data) {
                    $dataAmount =   number_format($data->amount);
                    return $dataAmount;
                })
                //
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    public function detailCategory(Request $req)
    {
        try {

            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
            }

            $data = Order::selectRaw('
            payments.payment_code          as code,
            order_details.product_name     as name,
            order_details.quantity         as quantity,
            order_details.final_amount     as amount')
                ->where('orders.outlet_id', $req->outlet_id)
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->join('products', 'products.id', '=', 'order_details.product_id')
                ->join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('product_categories.id', $req->id)
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('code', function ($data) {
                    return $data->code;
                })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('quantity', function ($data) {
                    return $data->quantity;
                })
                ->addColumn('amount', function ($data) {
                    $dataAmount =   number_format($data->amount);
                    return $dataAmount;
                })
                //
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function detailPayment(Request $req)
    {
        try {
            if ($req->date_type == "custom") {


                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
            }
            // where this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
            }
            $data = Order::selectRaw('
                    payments.payment_code          as code,
                    order_details.product_name     as name,
                    order_details.quantity         as quantity,
                    order_details.final_amount     as amount')
                ->where('orders.outlet_id', $req->outlet_id)
                ->whereBetween('orders.created_at', [$dateStart, $dateEnd])
                ->where('orders.workstate_id', 2)
                ->join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->join('payments', 'payments.order_id', '=', 'orders.id')
                ->where('payments.payment_method_id', $req->id)
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('code', function ($data) {
                    return $data->code;
                })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('quantity', function ($data) {
                    return $data->quantity;
                })
                ->addColumn('amount', function ($data) {
                    $dataAmount =   number_format($data->amount);
                    return $dataAmount;
                })
                //
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}


// backup product selling

// $data = Order::selectRaw('
// orders.transaction_date     as created_at,
// orders.order_type_name      as order_type_name,
// order_details.product_name  as product_name,
// order_details.final_amount  as total_amount,
// order_details.quantity      as quantity,
// product_categories.name     as product_category_name')
// ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
// ->Join('products', 'products.id', '=', 'order_details.product_id')
// ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
// ->where('orders.workstate_id', 2)
// ->where('orders.outlet_id', $req->id)
// ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
// ->get();
