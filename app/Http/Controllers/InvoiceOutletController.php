<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InvoiceOutletController extends Controller
{

    // Index Page
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = Outlet::all()->except(1);
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) use($req) {
                $url = 'suspend-outlet';
                $outlet_id = $req->outlet_id;
                return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('suspend_status', function($data) {
                $data->is_suspended == 1 ? $status = 'Diblokir' : $status = 'Aktif';
                return $status;
            })
            ->editColumn('start_date', function($data) {
                return date('d-m-Y', strtotime($data->start_date));
            })
            ->editColumn('end_date', function($data) {
                return date('d-m-Y', strtotime($data->end_date));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    
    // Get 1 Row Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Outlet::whereId($id)->first();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }    
    

    // Send Invoice
    public function sendInvoice(Request $req)
    {
        
    }

}