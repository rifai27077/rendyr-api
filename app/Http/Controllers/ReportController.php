<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
// use App\Models\ProductCategory;
// use GuzzleHttp\Psr7\Request;
// use Laravel\Lumen\Http\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Eloquent\Builder;
use App\Helpers\SellingReportHelper;
use Yajra\DataTables\DataTables;

class ReportController extends Controller
{

    // Selling Report

    //====================== gross sales/Penjualan Kotor ====================

    public function grossSales(Request $req)
    {
        try {
            // Query Data

            //if 7 day
            if ($req->date_type == "days") {
                $dateStart = Carbon::now();
                $dateEnd = Carbon::now()->subDays(7);
                $data = OrderDetail::whereBetween('created_at', [$dateEnd, $dateStart])->sum("total_amount");
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisMonth") {
                $data = OrderDetail::whereMonth('created_at', Carbon::now()->format('m'))->sum("total_amount");
                return response()->json($data);
            }
            // if last month
            else if ($req->date_type == "lastMonth") {
                $data = OrderDetail::whereMonth('created_at', Carbon::now()->subMonth()->format('m'))->sum("total_amount");
                return response()->json($data);
            }
            // if this year
            else if ($req->date_type == "year") {
                $data = OrderDetail::whereYear('created_at', Carbon::now()->format('Y'))->sum("total_amount");
                return response()->json($data);
            }
            //if last year
            else if ($req->date_type == "last year") {
                $data = OrderDetail::whereYear('created_at', Carbon::now()->subMonth()->format('Y'))->sum("total_amount");
            } else if ($req->date_type == "custom") {

                $start = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $end = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = OrderDetail::whereBetween('created_at', [$start, $end])->sum("total_amount");
                return response()->json($data);
            }

            // Return JSON            

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // ====================== Selling Index Product and Order ===================

    public function sellingIndex(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $start = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $end = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)
                    ->whereBetween('created_at', [$start, $end])->get();


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . $data->total_amount;
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now();
                $dateEnd =  Carbon::now()->subDays(7);

                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereBetween('created_at', [$dateEnd, $dateStart])->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . $data->total_amount;
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereMonth('created_at', Carbon::now()->format('m'))->whereYear('created_at', Carbon::now()->format('Y'))->get();


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereMonth('created_at', Carbon::now()->subMonth()->format('m'))->whereYear('created_at', Carbon::now()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereYear('created_at', Carbon::now()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // where last year
            else if ($req->date_type == "lastYear") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereYear('created_at', Carbon::now()->subYear()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            } else {

                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)
                    ->whereDay('created_at', Carbon::now()->format('d'))
                    ->whereMonth('created_at', Carbon::now()->format('m'))
                    ->whereYear('created_at', Carbon::now()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product->name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }


    // ====================== Selling Index Product and Order ===================

    public function sellingOrder(Request $req)
    {
        try {

            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {


                $start = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $end = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)
                    ->whereBetween('created_at', [$start, $end])->get();


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order->id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->order->customer_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now();
                $dateEnd =  Carbon::now()->subDays(7);

                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereBetween('created_at', [$dateEnd, $dateStart])->get();


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order->id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->order->customer_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereMonth('created_at', Carbon::now()->format('m'))->whereYear('created_at', Carbon::now()->format('Y'))->get();


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order->id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->order->customer_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereMonth('created_at', Carbon::now()->subMonth()->format('m'))->whereYear('created_at', Carbon::now()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order->id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->order->customer_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // where this year
            else if ($req->date_type == "year") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereYear('created_at', Carbon::now()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order->id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->order->customer_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            }
            // where last year
            else if ($req->date_type == "lastYear") {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)->whereYear('created_at', Carbon::now()->subYear()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order->id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->order->customer_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . $data->total_amount;
                        return $dataAmount;
                    })
                    ->removeColumn('id')
                    ->make(true);
            } else {
                $data = OrderDetail::with('product', 'product.productCategory', 'order')
                    ->where('outlet_id', $req->id)
                    ->whereDay('created_at', Carbon::now()->format('d'))
                    ->whereMonth('created_at', Carbon::now()->format('m'))
                    ->whereYear('created_at', Carbon::now()->format('Y'))->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('order_id', function ($data) {
                        return $data->order->id;
                    })
                    ->addColumn('name', function ($data) {
                        return $data->order->customer_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product->productCategory->name;
                    })
                    ->addColumn('order_type_name', function ($data) {
                        return $data->order->order_type_name;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . $data->total_amount;
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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

       
        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');  
            
            $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
            ->groupBy('product_id')
            ->whereBetween('created_at',[$dateStart,$dateEnd])->where('outlet_id',$req->id)
            ->get();
        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');   

            $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
            ->groupBy('product_id')
            ->whereBetween('created_at',[$dateStart,$dateEnd])->where('outlet_id',$req->id)
            ->get();
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
            
            $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
            ->groupBy('product_id')
            ->whereBetween('created_at',[$dateStart,$dateEnd])->where('outlet_id',$req->id)
            ->get();
        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s'); 

            $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
            ->groupBy('product_id')
            ->whereBetween('created_at',[$dateStart,$dateEnd])->where('outlet_id',$req->id)
            ->get();
        }else if($req->date_type == "custom"){
            $dateStart = $req->start;
            $dateEnd =  $req->end;

            $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
            ->groupBy('product_id')
            ->whereBetween('created_at',[$dateStart,$dateEnd])->where('outlet_id',$req->id)
            ->get();
        }else{
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');  
            
            $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total')
            ->groupBy('product_id')
            ->whereBetween('created_at',[$dateStart,$dateEnd])->where('outlet_id',$req->id)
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
        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            
            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            ->where('order_details.outlet_id',$req->id)
            ->groupBy(DB::raw('date(order_details.updated_at)'))
            ->orderBy('order_details.updated_at', 'ASC')
            ->get();

            return response()->json($data);
        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');  
            
            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            ->where('order_details.outlet_id',$req->id)
            ->groupBy(DB::raw('date(order_details.updated_at)'))
            ->orderBy('order_details.updated_at', 'ASC')
            ->get();

            return response()->json($data);
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');   

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            ->where('order_details.outlet_id',$req->id)
            ->groupBy(DB::raw('date(order_details.updated_at)'))
            ->orderBy('order_details.updated_at', 'ASC')
            ->get();

            return response()->json($data);
        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
            
            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            ->where('order_details.outlet_id',$req->id)
            ->groupBy(DB::raw('date(order_details.updated_at)'))
            ->orderBy('order_details.updated_at', 'ASC')
            ->get();

            return response()->json($data);
        }else if($req->date_type == "custom"){
            $dateStart = $req->start;
            $dateEnd =  $req->end;
            
            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            ->where('order_details.outlet_id',$req->id)
            ->groupBy(DB::raw('date(order_details.updated_at)'))
            ->orderBy('order_details.updated_at', 'ASC')
            ->get();

            return response()->json($data);
        }else{
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            
            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
            ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
            ->where('order_details.outlet_id',$req->id)
            ->groupBy(DB::raw('date(order_details.updated_at)'))
            ->orderBy('order_details.updated_at', 'ASC')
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

}
