<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Models\DetailStockOpname;
use App\Models\Inventory;
use App\Models\Outlet;
use App\Models\StockOpname;
use App\Models\Usage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class UsageController extends Controller
{

    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query
            $data = Usage::where([
                ['outlet_id', $req->outlet_id],
                ['is_first_login', 1]
            ]);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->where('usage_date', '>=', Carbon::parse($req->startDate)->hour(0)->format('Y-m-d H:i:s'))->where('usage_date', '<=', Carbon::parse($req->endDate)->hour(23)->format('Y-m-d H:i:s'));
            }
            $data->orderBy('created_at', 'DESC');
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'stock-opname';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('user_name', function ($data) use ($req) {
                    $name = $data->user->name ?? '';
                    return $name;
                })
                ->addColumn('outlet_name', function ($data) use ($req) {
                    $name = $data->outlet->name ?? '';
                    return $name;
                })
                // ->editColumn('created_at', function($data) use($req) {
                //     return date('d-m-Y H:i:s', strtotime($data->created_at));
                // })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = StockOpname::with('employee')->where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {

            // Query Data
            $data = StockOpname::with('employee')->where([
                ['id', $id]
            ])->first();
            // dd($data->employee->name);
            $data->employee_name = $data->employee->name;
            // dd($data->employee->userXRole->role->name);
            $data->employee_name_display = $data->employee->name . " (" . $data->employee->userXRole->role->name . ")";

            $detailStockOpname = DetailStockOpname::where('stock_opname_id', $id)->count();

            $data->item_amount = $detailStockOpname;

            if ($data->status == 0) {
                $data->status_name = "Open";
            } else {
                $data->status_name = "Selesai";
            }

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
    public function store(Request $req)
    {
        try {
            $today = Carbon::now()->format('Y-m-d');
            $outletLoginToday = Usage::where([
                ['outlet_id', $req->outlet_id],
                ['usage_date', $today],
            ])->first();
            // reduce active period
            $activePeriod = Outlet::find($req->outlet_id);
            if (!$outletLoginToday) {
                if ($activePeriod->active_period >= 0) {
                    $activePeriod->active_period = $activePeriod->active_period - 1;
                    $activePeriod->save();
                    // insert first person login
                    $usage = new Usage();
                    $usage->outlet_id = $req->outlet_id;
                    $usage->user_id = $req->user_id;
                    $usage->usage_date = $today;
                    $usage->is_first_login = 1;
                    $usage->save();
                }
            }
            return response()->json([
                'title' => 'success',
                'active_period' => $activePeriod->active_period
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
