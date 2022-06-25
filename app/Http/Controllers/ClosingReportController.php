<?php

namespace App\Http\Controllers;

use App\Models\ClosingReport;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class ClosingReportController extends Controller
{

    public function index(Request $req)
    {
        try {
            // Query Data
            $data = ClosingReport::where('outlet_id', $req->outlet_id)->where('system_total_amount', '!=', null)->orderBy('created_at', 'DESC')->get();
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('time_open', function ($data) {
                    return Carbon::parse($data->time_open)->format('m-d-Y H:i');
                })
                ->addColumn('time_close', function ($data) {
                    return Carbon::parse($data->time_close)->format('m-d-Y H:i');
                })
                ->editColumn('starting_cash', function ($data) {
                    return 'Rp ' . number_format($data->starting_cash);
                })
                ->editColumn('actual_total_amount', function ($data) {
                    return 'Rp ' . number_format($data->actual_total_amount);
                })
                ->editColumn('system_total_amount', function ($data) {
                    return 'Rp ' . number_format($data->system_total_amount);
                })
                ->make(true);
        } catch (\Exception $e) {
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
