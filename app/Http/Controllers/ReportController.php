<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\ProductCategory;
use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\DataTables;

class ReportController extends Controller
{
    // Selling Report

    // gross sales/Penjualan Kotor

    public function grossSales(Request $req)
    {
        try {
            // Query Data

           //if 7 day
           if($req->date_type == "days"){
               $data = OrderDetail::whereRaw('date(created_at)',Carbon::now()->subDays(7))->sum("total_amount");
           }
           // if this month
           else if($req->date_type == "this month"){
               $data = OrderDetail::whereMonth('created_at',Carbon::now()->format('m'))->sum("total_amount");
           }
           // if last month
           else if ($req->date_type == "last month"){
               $data = OrderDetail::whereMonth('created_at',Carbon::now()->subMonth()->format('m'))->sum("total_amount");
           }
           // if this year
           else if($req->date_type == "this year"){
               $data = OrderDetail::whereMonth('created_at',Carbon::now()->format('Y'))->sum("total_amount");
           }
           //if last year
           else if ($req->date_type == "last year"){
               $data = OrderDetail::whereMonth('created_at',Carbon::now()->subMonth()->format('Y'))->sum("total_amount");
           }else{
               $data = OrderDetail::whereBetween('created_at',[$req->from,$req->to])->sum("total_amount");
           }

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // public function netSales(Request $req)
    // {
    //     try {
    //         // Query Data

    //        //if 7 day
    //        if($req->date_type == "days"){
    //            $gross = OrderDetail::whereRaw('date(created_at)',Carbon::now()->subDays(7))->sum("total_amount");

    //        }
    //        // if this month
    //        else if($req->date_type == "this month"){
    //            $gross = OrderDetail::whereMonth('created_at',Carbon::now()->format('m'))->sum("total_amount");
    //        }
    //        // if last month
    //        else if ($req->date_type == "last month"){
    //            $gross = OrderDetail::whereMonth('created_at',Carbon::now()->subMonth()->format('m'))->sum("total_amount");
    //        }
    //        // if this year
    //        else if($req->date_type == "this year"){
    //            $gross = OrderDetail::whereMonth('created_at',Carbon::now()->format('Y'))->sum("total_amount");
    //        }
    //        //if last year
    //        else if ($req->date_type == "last year"){
    //            $gross = OrderDetail::whereMonth('created_at',Carbon::now()->subMonth()->format('Y'))->sum("total_amount");
    //        }else{
    //            $gross = OrderDetail::whereBetween('created_at',[$req->from,$req->to])->sum("total_amount");
    //        }

    //         // Return JSON
    //         return response()->json($data);

    //     } catch (\Exception $e) {

    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);

    //     }
    // }
    // }

    // public function bestCategory()
    // {
    //     try{
    //         $data = 
    //     }
    // }

}