<?php

namespace App\Http\Controllers;

use App\Models\ProductVariance;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Helpers\SellingReportHelper;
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
                      sum(order_details.total_amount) as total_amount')
                    ->join('order_details','order_details.order_id','=','orders.id')
                    ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
                    ->where('orders.workstate_id',2)
                    ->where('order_details.outlet_id',$req->outlet_id)
                    ->get();
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisDay") {
                $dateStart =Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
                // $data = OrderDetail::whereBetween('created_at', [$dateEnd, $dateStart])->where('outlet_id', $req->outlet_id)
                //     ->sum("total_amount");
                $data = Order::selectRaw('
                      sum(order_details.total_amount) as total_amount')
                    ->join('order_details','order_details.order_id','=','orders.id')
                    ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
                    ->where('orders.workstate_id',2)
                    ->where('order_details.outlet_id',$req->outlet_id)
                    ->get();
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.total_amount) as total_amount')
              ->join('order_details','order_details.order_id','=','orders.id')
              ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
              ->where('orders.workstate_id',2)
              ->where('order_details.outlet_id',$req->outlet_id)
              ->get();

                return response()->json($data);
            }
            // if last month
            else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.total_amount) as total_amount')
              ->join('order_details','order_details.order_id','=','orders.id')
              ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
              ->where('orders.workstate_id',2)
              ->where('order_details.outlet_id',$req->outlet_id)
              ->get();

                return response()->json($data);
            }
            // if this year
            else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                sum(order_details.total_amount) as total_amount')
              ->join('order_details','order_details.order_id','=','orders.id')
              ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
              ->where('orders.workstate_id',2)
              ->where('order_details.outlet_id',$req->outlet_id)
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
                    sum(order_details.total_amount) as total_amount')
                  ->join('order_details','order_details.order_id','=','orders.id')
                  ->whereBetween('order_details.created_at', [$dateStart,$dateEnd])
                  ->where('orders.workstate_id',2)
                  ->where('order_details.outlet_id',$req->outlet_id)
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
                  LEFT JOIN products as p ON o.product_id = p.id
                  LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
                  LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
                  LEFT JOIN suppliers as s ON s.id = po.supplier_id 
                  WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
                  ");
                return response()->json($data);
            }
            // if this month
            else if ($req->date_type == "thisDay") {
                $dateStart =Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
                // $data = OrderDetail::whereBetween('created_at', [$dateEnd, $dateStart])->where('outlet_id', $req->outlet_id)
                //     ->sum("total_amount");
                $data = DB::select("SELECT 
                   
                (IFNULL(p.sales_price,0)*SUM(IFNULL(o.quantity,0)))-(IFNULL(po.unit_price,0)*SUM(IFNULL(o.quantity,0))) as laba
                

              FROM order_details as o
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
              LEFT JOIN suppliers as s ON s.id = po.supplier_id 
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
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
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
              LEFT JOIN suppliers as s ON s.id = po.supplier_id 
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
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
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
              LEFT JOIN suppliers as s ON s.id = po.supplier_id 
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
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
              LEFT JOIN products as p ON o.product_id = p.id
              LEFT JOIN product_categories as pc on pc.id = p.product_category_id
              LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
              LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
              LEFT JOIN suppliers as s ON s.id = po.supplier_id 
              WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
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
                  LEFT JOIN products as p ON o.product_id = p.id
                  LEFT JOIN product_categories as pc on pc.id = p.product_category_id
                  LEFT JOIN product_x_product_material as pxm on pxm.product_id = o.product_id 
                  LEFT JOIN po ON po.product_material_id = pxm.product_material_id 
                  LEFT JOIN suppliers as s ON s.id = po.supplier_id 
                  WHERE (o.created_at BETWEEN  '$dateStart' AND '$dateEnd')  AND o.outlet_id = $req->outlet_id
                  ");
                return response()->json($data);
            }

            // Return JSON            

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // ====================== Selling Product  ===================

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
                    sum(order_details.total_amount) as total_amount,
                    sum( order_details.quantity) as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('product_names')
                    ->get();

            
                    for($a = 0; $a < count($data) ; $a++){
                        if($data[$a]["variance"] == 0){
                            $data[$a]["variance"] = $data[$a]["variance"];
                        }else{
                            $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                            $data[$a]["varianceName"] = $variance[0]["name"];
                        }
                    }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance == 0){
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0];
                            return $name ;
                        }else{
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0] ." (". $data->varianceName.")";
                            return $name ;    
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount = "Rp " . number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount,
                    sum( order_details.quantity) as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('product_names')
                    ->get();

                    for($a = 0; $a < count($data) ; $a++){
                        if($data[$a]["variance"] == 0){
                            $data[$a]["variance"] = $data[$a]["variance"];
                        }else{
                            $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                            $data[$a]["varianceName"] = $variance[0]["name"];
                        }
                    }
                    
                    return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance == 0){
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0];
                            return $name ;
                        }else{
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0] ." (". $data->varianceName.")";
                            return $name ;    
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount = "Rp " . number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
                    ->make(true);
            }
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                    orders.transaction_date     as created_at, 
                    orders.order_type_name      as order_type_name,
                    concat(order_details.product_name,"#",order_details.product_variance_id)  as product_names,
                    order_details.amount        as amount,
                    order_details.product_variance_id as variance,
                    product_categories.name     as product_category_name,
                    sum(order_details.total_amount) as total_amount,
                    sum( order_details.quantity) as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('product_names')
                    ->get();

                    for($a = 0; $a < count($data) ; $a++){
                        if($data[$a]["variance"] == 0){
                            $data[$a]["variance"] = $data[$a]["variance"];
                        }else{
                            $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                            $data[$a]["varianceName"] = $variance[0]["name"];
                        }
                    }
                
                    
                    return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance == 0){
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0];
                            return $name ;
                        }else{
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0] ." (". $data->varianceName.")";
                            return $name ;    
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount = "Rp " . number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount,
                    sum( order_details.quantity) as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('product_names')
                    ->get();

                    for($a = 0; $a < count($data) ; $a++){
                        if($data[$a]["variance"] == 0){
                            $data[$a]["variance"] = $data[$a]["variance"];
                        }else{
                            $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                            $data[$a]["varianceName"] = $variance[0]["name"];
                        }
                    }
                
                    return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance == 0){
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0];
                            return $name ;
                        }else{
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0] ." (". $data->varianceName.")";
                            return $name ;    
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount = "Rp " . number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount,
                    sum( order_details.quantity) as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('product_names')
                    ->get();

                    for($a = 0; $a < count($data) ; $a++){
                        if($data[$a]["variance"] == 0){
                            $data[$a]["variance"] = $data[$a]["variance"];
                        }else{
                            $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                            $data[$a]["varianceName"] = $variance[0]["name"];
                        }
                    }
                
                    return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance == 0){
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0];
                            return $name ;
                        }else{
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0] ." (". $data->varianceName.")";
                            return $name ;    
                        }
                    })
                    ->addColumn('product_category_name', function ($data) {
                        return $data->product_category_name;
                    })
                    ->addColumn('amount', function ($data) {
                        $amount = "Rp " . number_format($data->amount);
                        return $amount;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount,
                    sum( order_details.quantity) as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('product_names')
                    ->get();

                    for($a = 0; $a < count($data) ; $a++){
                        if($data[$a]["variance"] == 0){
                            $data[$a]["variance"] = $data[$a]["variance"];
                        }else{
                            $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                            $data[$a]["varianceName"] = $variance[0]["name"];
                        }
                    }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance == 0){
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0];
                            return $name ;
                        }else{
                            $dataName = explode("#",$data->product_names);
                            $name = $dataName[0] ." (". $data->varianceName.")";
                            return $name ;    
                        }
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
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                order_details.total_amount as total_amount,
                order_details.quantity as quantity')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->get();

                for($a = 0; $a < count($data) ; $a++){
                    if($data[$a]["variance"] != 0){
                        $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }else{
                        $data[$a]["variance"] =$data[$a]["variance"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('H:i d-m-Y ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        return $data->product_name;
                    })
                    ->addColumn('product_category_name', function ($data) {
                        if($data->variance != 0 ){
                            return $data->product_name ." (". $data->varianceName.")";
                        }else{
                            return $data->product_name ;
                        }
                    })
                    ->addColumn('order_type', function ($data) {
                        return $data->order_type_name;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->quantity;
                    })
                    ->addColumn('total_amount', function ($data) {
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                order_details.total_amount as total_amount,
                order_details.quantity as quantity')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->get();

                for($a = 0; $a < count($data) ; $a++){
                    if($data[$a]["variance"] != 0){
                        $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }else{
                        $data[$a]["variance"] =$data[$a]["variance"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('H:i d-m-Y ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance != 0){
                            return $data->product_name ." (". $data->varianceName.")";
                        }else{
                            return $data->product_name ;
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
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
                    ->make(true);
            }
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

                $data = Order::selectRaw('
                orders.transaction_date     as created_at, 
                orders.order_type_name      as order_type_name,
                order_details.product_name  as product_name,
                product_categories.name     as product_category_name,
                order_details.product_variance_id   as variance,
                order_details.total_amount as total_amount,
                order_details.quantity as quantity')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->get();

                for($a = 0; $a < count($data) ; $a++){
                    if($data[$a]["variance"] != 0){
                        $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }else{
                        $data[$a]["variance"] =$data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('H:i d-m-Y ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance != 0){
                            return $data->product_name ." (". $data->varianceName.")";
                        }else{
                            return $data->product_name ;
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
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                order_details.total_amount as total_amount,
                order_details.quantity as quantity')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->get();

                for($a = 0; $a < count($data) ; $a++){
                    if($data[$a]["variance"] != 0){
                        $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }else{
                        $data[$a]["variance"] =$data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('H:i d-m-Y ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance != 0){
                            return $data->product_name ." (". $data->varianceName.")";
                        }else{
                            return $data->product_name ;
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
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                order_details.total_amount as total_amount,
                order_details.quantity as quantity')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->get();

                for($a = 0; $a < count($data) ; $a++){
                    if($data[$a]["variance"] != 0){
                        $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }else{
                        $data[$a]["variance"] =$data[$a]["variance"];
                    }
                }


                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('H:i d-m-Y ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                        if($data->variance != 0){
                            return $data->product_name ." (". $data->varianceName.")";
                        }else{
                            return $data->product_name ;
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
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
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
                order_details.total_amount as total_amount,
                order_details.quantity as quantity')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->get();

                for($a = 0; $a < count($data) ; $a++){
                    if($data[$a]["variance"] != 0){
                        $variance = ProductVariance::where('id',$data[$a]["variance"])->get('name');
                        $data[$a]["varianceName"] = $variance[0]["name"];
                    }else{
                        $data[$a]["variance"] =$data[$a]["variance"];
                    }
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($data) {
                        return date('H:i d-m-Y ', strtotime($data->created_at));
                    })
                    ->addColumn('product_name', function ($data) {
                         if($data->variance != 0){
                            return $data->product_name ." (". $data->varianceName.")";
                        }else{
                            return $data->product_name ;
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
                        $dataAmount =  "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount; 
                    })
                    // ->removeColumn('id')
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
                        $unit_price = "Rp " . number_format($data->harga_beli, null, null, '.');
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {
                        
                        $sales_price =  "Rp " . number_format($data->harga_jual, null, null, '.');
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =  "Rp " . number_format($data->modal, null, null, '.');
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =  "Rp " . number_format($data->omset, null, null, '.');
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =  "Rp " . number_format($data->laba, null, null, '.');
                        return $laba;
                    })
                    ->removeColumn('id')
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
                  $unit_price = "Rp " . number_format($data->harga_beli, null, null, '.');
                  return $unit_price;
              })
              ->addColumn('sales_price', function ($data) {
                  
                  $sales_price =  "Rp " . number_format($data->harga_jual, null, null, '.');
                  return $sales_price;
              })
              ->addColumn('quantity', function ($data) {
                  return $data->terjual;
              })
              ->addColumn('capital', function ($data) {
                  $modal =  "Rp " . number_format($data->modal, null, null, '.');
                  return $modal;
              })
              ->addColumn('income', function ($data) {
                  $omset =  "Rp " . number_format($data->omset, null, null, '.');
                  return $omset;
              })
              ->addColumn('profit', function ($data) {
                  $laba =  "Rp " . number_format($data->laba, null, null, '.');
                  return $laba;
              })
              ->removeColumn('id')
              ->make(true);
            }
            else if ($req->date_type == "days") {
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
                  $unit_price = "Rp " . number_format($data->harga_beli, null, null, '.');
                  return $unit_price;
              })
              ->addColumn('sales_price', function ($data) {
                  
                  $sales_price =  "Rp " . number_format($data->harga_jual, null, null, '.');
                  return $sales_price;
              })
              ->addColumn('quantity', function ($data) {
                  return $data->terjual;
              })
              ->addColumn('capital', function ($data) {
                  $modal =  "Rp " . number_format($data->modal, null, null, '.');
                  return $modal;
              })
              ->addColumn('income', function ($data) {
                  $omset =  "Rp " . number_format($data->omset, null, null, '.');
                  return $omset;
              })
              ->addColumn('profit', function ($data) {
                  $laba =  "Rp " . number_format($data->laba, null, null, '.');
                  return $laba;
              })
              ->removeColumn('id')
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
                  $unit_price = "Rp " . number_format($data->harga_beli, null, null, '.');
                  return $unit_price;
              })
              ->addColumn('sales_price', function ($data) {
                  
                  $sales_price =  "Rp " . number_format($data->harga_jual, null, null, '.');
                  return $sales_price;
              })
              ->addColumn('quantity', function ($data) {
                  return $data->terjual;
              })
              ->addColumn('capital', function ($data) {
                  $modal =  "Rp " . number_format($data->modal, null, null, '.');
                  return $modal;
              })
              ->addColumn('income', function ($data) {
                  $omset =  "Rp " . number_format($data->omset, null, null, '.');
                  return $omset;
              })
              ->addColumn('profit', function ($data) {
                  $laba =  "Rp " . number_format($data->laba, null, null, '.');
                  return $laba;
              })
              ->removeColumn('id')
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
                        $unit_price = "Rp " . number_format($data->harga_beli, null, null, '.');
                        return $unit_price;
                    })
                    ->addColumn('sales_price', function ($data) {
                        
                        $sales_price =  "Rp " . number_format($data->harga_jual, null, null, '.');
                        return $sales_price;
                    })
                    ->addColumn('quantity', function ($data) {
                        return $data->terjual;
                    })
                    ->addColumn('capital', function ($data) {
                        $modal =  "Rp " . number_format($data->modal, null, null, '.');
                        return $modal;
                    })
                    ->addColumn('income', function ($data) {
                        $omset =  "Rp " . number_format($data->omset, null, null, '.');
                        return $omset;
                    })
                    ->addColumn('profit', function ($data) {
                        $laba =  "Rp " . number_format($data->laba, null, null, '.');
                        return $laba;
                    })
                    ->removeColumn('id')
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
                  $unit_price = "Rp " . number_format($data->harga_beli, null, null, '.');
                  return $unit_price;
              })
              ->addColumn('sales_price', function ($data) {
                  
                  $sales_price =  "Rp " . number_format($data->harga_jual, null, null, '.');
                  return $sales_price;
              })
              ->addColumn('quantity', function ($data) {
                  return $data->terjual;
              })
              ->addColumn('capital', function ($data) {
                  $modal =  "Rp " . number_format($data->modal, null, null, '.');
                  return $modal;
              })
              ->addColumn('income', function ($data) {
                  $omset =  "Rp " . number_format($data->omset, null, null, '.');
                  return $omset;
              })
              ->addColumn('profit', function ($data) {
                  $laba =  "Rp " . number_format($data->laba, null, null, '.');
                  return $laba;
              })
              ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.id')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.id')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.id')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.id')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.id')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.id')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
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
                sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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
                    $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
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
                    sum(order_details.total_amount) as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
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
                sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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
                    $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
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
                    sum(order_details.total_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.order_type_name')
                    ->get();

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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.order_type_name')
                    ->get();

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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.order_type_name')
                    ->get();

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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.order_type_name')
                    ->get();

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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.order_type_name')
                    ->get();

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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount,
                    sum(order_details.quantity)         as quantity')
                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('orders.order_type_name')
                    ->get();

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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                    sum(order_details.total_amount)     as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', $req->id)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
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
                        $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
                        return $dataAmount;
                    })
                    ->removeColumn('id')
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
                sum(order_details.total_amount)     as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->join('payments','payments.order_id','=','orders.id')
                ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('payment_methods.name')
                ->orderBy('orders.id','ASC')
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
                    $dataAmount = "Rp " . number_format($data->total_amount, null, null, '.');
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


        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(total_amount) as total,product_variance_id')
                ->groupBy('product_names')
                ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
                ->get();
            for($a = 0; $a< count($data);$a++){
                if($data[$a]['product_variance_id'] != 0){
                    $dataVariance = ProductVariance::where('id',$data[$a]['product_variance_id'])->get('name');
                    $productName = explode("#",$data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0]."(".$dataVariance[0]['name'].")";
                }else{
                    $productName = explode("#",$data[$a]['product_names']);
                    $data[$a]['product_name'] =  $productName[0];
                }
            }
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(total_amount) as total,product_variance_id')
                ->groupBy('product_names')
                ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
                ->get();

                for($a = 0; $a< count($data);$a++){
                    if($data[$a]['product_variance_id'] != 0){
                        $dataVariance = ProductVariance::where('id',$data[$a]['product_variance_id'])->get('name');
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0]."(".$dataVariance[0]['name'].")";
                    }else{
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0];
                    }
                }
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(total_amount) as total,product_variance_id')
                ->groupBy('product_names')
                ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
                ->get();

                for($a = 0; $a< count($data);$a++){
                    if($data[$a]['product_variance_id'] != 0){
                        $dataVariance = ProductVariance::where('id',$data[$a]['product_variance_id'])->get('name');
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0]."(".$dataVariance[0]['name'].")";
                    }else{
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0];
                    }
                }
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(total_amount) as total,product_variance_id')
                ->groupBy('product_names')
                ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
                ->get();

                for($a = 0; $a< count($data);$a++){
                    if($data[$a]['product_variance_id'] != 0){
                        $dataVariance = ProductVariance::where('id',$data[$a]['product_variance_id'])->get('name');
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0]."(".$dataVariance[0]['name'].")";
                    }else{
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0];
                    }
                }
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(total_amount) as total,product_variance_id')
                ->groupBy('product_names')
                ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
                ->get();

                for($a = 0; $a< count($data);$a++){
                    if($data[$a]['product_variance_id'] != 0){
                        $dataVariance = ProductVariance::where('id',$data[$a]['product_variance_id'])->get('name');
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0]."(".$dataVariance[0]['name'].")";
                    }else{
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0];
                    }
                }
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = OrderDetail::selectRaw('concat(product_name,"#",product_variance_id) as product_names,SUM(total_amount) as total,product_variance_id')
                ->groupBy('product_names')
                ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
                ->get();

                for($a = 0; $a< count($data);$a++){
                    if($data[$a]['product_variance_id'] != 0){
                        $dataVariance = ProductVariance::where('id',$data[$a]['product_variance_id'])->get('name');
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0]."(".$dataVariance[0]['name'].")";
                    }else{
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0];
                    }
                }
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('product_name,SUM(total_amount) as total,product_variance_id')
                ->groupBy('product_id')
                ->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $req->id)
                ->get();

                for($a = 0; $a< count($data);$a++){
                    if($data[$a]['product_variance_id'] != 0){
                        $dataVariance = ProductVariance::where('id',$data[$a]['product_variance_id'])->get('name');
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0]."(".$dataVariance[0]['name'].")";
                    }else{
                        $productName = explode("#",$data[$a]['product_names']);
                        $data[$a]['product_name'] =  $productName[0];
                    }
                }
        }

        return response()->json($data);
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
            sum(order_details.total_amount)   as total_amount')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.total_amount)   as total_amount')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.total_amount)   as total_amount')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.total_amount)   as total_amount')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.total_amount)   as total_amount')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('orders.order_type_name')
                ->get();
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.total_amount)   as total_amount')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('orders.order_type_name')
                ->get();
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            orders.order_type_name            as order_type_name,
            sum(order_details.total_amount)   as total_amount')
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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
            sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('product_categories.name')
                ->get();
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                ->groupBy('product_categories.name')
                ->get();
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            product_categories.name     as product_category_name,
            sum(order_details.total_amount) as total_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->id)
                ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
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

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
                ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
                ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
                ->where('order_details.outlet_id', $req->id)
                ->groupBy(DB::raw('date(order_details.updated_at)'))
                ->orderBy('order_details.updated_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
                ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
                ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
                ->where('order_details.outlet_id', $req->id)
                ->groupBy(DB::raw('date(order_details.updated_at)'))
                ->orderBy('order_details.updated_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
                ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
                ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
                ->where('order_details.outlet_id', $req->id)
                ->groupBy(DB::raw('date(order_details.updated_at)'))
                ->orderBy('order_details.updated_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
                ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
                ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
                ->where('order_details.outlet_id', $req->id)
                ->groupBy(DB::raw('date(order_details.updated_at)'))
                ->orderBy('order_details.updated_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
                ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
                ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
                ->where('order_details.outlet_id', $req->id)
                ->groupBy(DB::raw('date(order_details.updated_at)'))
                ->orderBy('order_details.updated_at', 'ASC')
                ->get();

            return response()->json($data);
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
                ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
                ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
                ->where('order_details.outlet_id', $req->id)
                ->groupBy(DB::raw('date(order_details.updated_at)'))
                ->orderBy('order_details.updated_at', 'ASC')
                ->get();

            return response()->json($data);
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = OrderDetail::selectRaw('date(order_details.updated_at) as transaction_date, SUM(order_details.total_amount) as total')
                ->leftJoin('orders', 'orders.id', '=', 'order_details.id')
                ->whereBetween('order_details.updated_at', [$dateStart, $dateEnd])
                ->where('order_details.outlet_id', $req->id)
                ->groupBy(DB::raw('date(order_details.updated_at)'))
                ->orderBy('order_details.updated_at', 'ASC')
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
                    sum(order_details.total_amount)   as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
                    ->get();

                    return response()->json($data);
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.total_amount)   as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
                    ->get();

                    return response()->json($data);
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
            payment_methods.name              as payment_method,
            sum(order_details.total_amount)   as total_amount')

            ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
            ->Join('products', 'products.id', '=', 'order_details.product_id')
            ->join('payments','payments.order_id','=','orders.id')
            ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
            ->where('orders.workstate_id', 2)
            ->where('orders.outlet_id', 2)
            ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
            ->groupBy('payment_methods.name')
            ->orderBy('orders.id','ASC')
            ->get();

            return response()->json($data);
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.total_amount)   as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
                    ->get();

                    return response()->json($data);
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.total_amount)   as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
                    ->get();

                    return response()->json($data);
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.total_amount)   as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
                    ->get();

                    return response()->json($data);
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');

            $data = Order::selectRaw('
                    payment_methods.name              as payment_method,
                    sum(order_details.total_amount)   as total_amount')

                    ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                    ->Join('products', 'products.id', '=', 'order_details.product_id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->join('payment_methods','payment_methods.id','=','payments.payment_method_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->groupBy('payment_methods.name')
                    ->orderBy('orders.id','ASC')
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

    public function detailOrder(Request $req){
        try{
        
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
                    order_details.total_amount     as amount')
                    ->join('order_details','order_details.order_id','=','orders.id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->where('orders.outlet_id',$req->outlet_id)
                    ->whereBetween('orders.created_at',[$dateStart,$dateEnd])
                    ->where('orders.id',$req->id)->get();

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
                                $dataAmount =  "Rp " . number_format($data->amount, null, null, '.');
                                return $dataAmount;
                            })
                            // ->removeColumn('id')
                            ->make(true);
        }catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    public function detailOrderType(Request $req){
        try{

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
            order_details.total_amount     as amount')
            ->join('order_details','order_details.order_id','=','orders.id')
            ->join('payments','payments.order_id','=','orders.id')
            ->where('orders.workstate_id',2)
            ->where('orders.outlet_id',$req->outlet_id)
            ->whereBetween('orders.created_at',[$dateStart,$dateEnd])
            ->where('orders.order_type_id',$req->id)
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
                        $dataAmount =  "Rp " . number_format($data->amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
                    ->make(true);
        }catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    public function detailCategory(Request $req){
        try{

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
            order_details.total_amount     as amount')
            ->join('order_details','order_details.order_id','=','orders.id')
            ->join('payments','payments.order_id','=','orders.id')
            ->join('products','products.id','=','order_details.product_id')
            ->join('product_categories','product_categories.id','=','products.product_category_id')
            ->where('orders.workstate_id',2)
            ->where('orders.outlet_id',$req->outlet_id)
            ->whereBetween('orders.created_at',[$dateStart,$dateEnd])
            ->where('product_categories.id',$req->id)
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
                        $dataAmount =  "Rp " . number_format($data->amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
                    ->make(true);
        }catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function detailPayment(Request $req){
        try{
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
                    order_details.total_amount     as amount')
                    ->join('order_details','order_details.order_id','=','orders.id')
                    ->join('payments','payments.order_id','=','orders.id')
                    ->where('orders.workstate_id',2)
                    ->where('orders.outlet_id',$req->outlet_id)
                    ->whereBetween('orders.created_at',[$dateStart,$dateEnd])
                    ->where('payments.payment_method_id',$req->id)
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
                        $dataAmount =  "Rp " . number_format($data->amount, null, null, '.');
                        return $dataAmount;
                    })
                    // ->removeColumn('id')
                    ->make(true);
        }catch (\Exception $e) {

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
// order_details.total_amount  as total_amount,
// order_details.quantity      as quantity,
// product_categories.name     as product_category_name')
// ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
// ->Join('products', 'products.id', '=', 'order_details.product_id')
// ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
// ->where('orders.workstate_id', 2)
// ->where('orders.outlet_id', $req->id)
// ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
// ->get();
