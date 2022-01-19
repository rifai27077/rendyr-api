<?php

namespace App\Http\Controllers;

use App\Models\ClosingReport;
use App\Models\Outlet;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Carbon;
use phpDocumentor\Reflection\Types\Null_;
use Yajra\DataTables\Facades\DataTables;


class ClosingReportController extends Controller
{


    // Construktor
    public function index(Request $req)
    {
        try {
            
            // Query Data
            $data = ClosingReport::where('outlet_id', $req->outlet_id)->where('system_total_amount','!=',Null)->get();
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()
                // ->addColumn('action', function ($data) {
                //     $url = 'product';
                //     return view('component.action_column', compact('data', 'url'))->render();
                // })
                ->addColumn('time_open', function ($data) {
                    return Carbon::parse($data->time_open)->format('m-d-Y H:i') ;
                })
                ->addColumn('time_close', function ($data) {
                    return Carbon::parse($data->time_close)->format('m-d-Y H:i');
                })
                // ->editColumn('created_at', function ($data) {
                //     return date('d-m-Y', strtotime($data->created_at));
                // })
                ->editColumn('starting_cash', function ($data) {
                    return 'Rp ' . number_format($data->starting_cash);
                })
                ->editColumn('actual_total_amount', function ($data) {
                    return 'Rp ' . number_format($data->actual_total_amount);
                })
                ->editColumn('system_total_amount', function ($data) {
                    return 'Rp ' . number_format($data->system_total_amount);
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    

    // Get 1 Data
    public function get($id, Request $req)
    {
        try {
            // Query Data
            $data = Outlet::whereId($id)->first();
            if ($data) {
                $data->image = $req->getSchemeAndHttpHost() . '/image/outlet/' . $data->image;
            }
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


  


}
