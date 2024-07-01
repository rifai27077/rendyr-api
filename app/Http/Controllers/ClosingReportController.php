<?php

namespace App\Http\Controllers;

use App\Models\ClosingReport;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class ClosingReportController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = ClosingReport::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->where('system_total_amount', '!=', null)
            ->orderBy('created_at', 'DESC');
        return DataTables::eloquent($data)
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
            ->orderColumn('staff_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('staff_name', $order);
            })
            ->orderColumn('time_open', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('time_open', $order);
            })
            ->orderColumn('time_close', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('time_close', $order);
            })
            ->orderColumn('actual_total_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('actual_total_amount', $order);
            })
            ->make(true);
    }

}
