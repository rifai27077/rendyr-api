<?php

namespace App\Http\Controllers;


use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

class PaymentController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'code' => 'requires|string',
            'order_id' => 'required|numeric|exists:App\Models\Order,id',
            'payment_type_id' => 'required|numeric|exists:App\Models\PaymentType,id',
            'payment_type_name' => 'required|string|min:3',
            'payment_method_id' => 'required|numeric|exists:App\Models\PaymentMethod,id',
            'payment_method_name' => 'required|string|min:3',
            'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
            'customer_name' => 'required|string|min:3',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/'
        ]);
    }


    // Get All Data
    public function index()
    {
        try {

            // Query Data
            $data = Payment::all();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // Get All Data
    public function indexTable(Request $req)
    {
        try {

            // Query Data
            $data = Payment::where('outlet_id',$req->outlet_id)->orderBy('id',"DESC");

            if ($req->has('endDate') && $req->has('startDate') && $req->endDate != '' && $req->startDate != '') {
                $data->where('created_at', '>=', Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'))->where('created_at', '<=', Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s'));
            }

            if($req->has('dataKey') &&  $req->keyPayment != ""){
                $data->where('payment_code','LIKE','%'.$req->keyPayment.'%');
            }

            // Return JSON
            return DataTables::of($data->get())
            ->addIndexColumn()
            // ->addColumn('action', function ($data) use ($req) {
            //     $url = 'payments';
            //     $outlet_id = $req->outlet_id;
            //     return view('component.expense_action_column', compact('data', 'url', 'outlet_id'))->render();
            // })
            ->editColumn('payment_code', function ($data) {
                return $data->payment_code;
            })
            ->editColumn('payment_date', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('total_amount', function ($data) {
                return 'Rp ' . number_format($data->total_amount, 0, null, '.');
            })
            ->editColumn('notes', function ($data) {
                $source = "Kasir";
                if(substr($data->code,0,3) == "SO-"){
                    $source = "Back Office";
                }else{
                    $source = "Kasir";
                }

                return $source;
            })
            ->editColumn('final_amount', function ($data) {
                return 'Rp ' . number_format($data->final_amount, 0, null, '.');
            })
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get 1 Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Payment::findOrFail($id);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // fetch Data By Payment Method
    public function getHistory(Request $req, $id)
    {
        try {

            // Query Data
            $data = Payment::where('payment_method_id',$id)->where('outlet_id',$req->outlet_id);

            if ($req->has('endDate') && $req->has('startDate') && $req->endDate != '' && $req->startDate != '') {
                $data->where('created_at', '>=', Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'))->where('created_at', '<=', Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s'));
            }

            // Return JSON
            return DataTables::of($data->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'payments';
                $outlet_id = $req->outlet_id;
                return view('component.expense_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->editColumn('payment_date', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('total_amount', function ($data) {
                return 'Rp ' . number_format($data->total_amount, 0, null, '.');
            })
            ->editColumn('notes', function ($data) {
                $source = "Kasir";
                if(substr($data->code,0,3) == "SO-"){
                    $source = "Back Office";
                }else{
                    $source = "Kasir";
                }

                return $source;
            })
            ->editColumn('final_amount', function ($data) {
                return 'Rp ' . number_format($data->final_amount, 0, null, '.');
            })
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // summary
    public function summary(Request $req,$id)
    {

        $data = Payment::where('payment_method_id',$id)->where('outlet_id',$req->outlet_id);

        if ($req->has('endDate') && $req->has('startDate') && $req->endDate != '' && $req->startDate != '') {
            $data->where('created_at', '>=', Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'))->where('created_at', '<=', Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s'));
        }
        $data = $data->selectRaw('SUM(final_amount) as amount')->get();

        return response()->json($data);
    }

    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            Payment::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!'
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Data
            Payment::whereId($id)->update($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            Payment::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!',
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
