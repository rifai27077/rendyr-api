<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PaymentMethodController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|min:3',
            'description' => 'nullable',
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = PaymentMethod::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'payment-method';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get E-Wallet Payment Method
    public function fetchEWallet()
    {
        try {

            // Query Data
            $data = PaymentMethod::where('outlet_id', 0)->where('is_e_wallet', 1)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Other Payment Method
    public function fetchOtherPaymentMethod()
    {
        try {

            // Query Data
            $data = PaymentMethod::where('outlet_id', 0)->where('is_e_wallet', 2)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Data
    public function fetch()
    {
        try {

            // Query Data
            $data = PaymentMethod::whereIn('is_e_wallet',[0,3])->where('outlet_id', 0)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    // Get Data
    public function fetchInvoice()
    {
        try {

            // Query Data
            $data = PaymentMethod::whereIn('is_e_wallet', [0,3])->where('outlet_id', 0)->get();

            // Return JSON
            return response()->json($data);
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
            $data = PaymentMethod::findOrFail($id);

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get By Outlet
    public function getByOutlet(Request $req, $outletId)
    {
        try {

            // Query Data
            $data = PaymentMethod::where('outlet_id', $outletId);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'payment-method';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Data
    public function fetchByOutlet($outletId)
    {
        try {

            // Query Data
            $data = PaymentMethod::where('outlet_id', $outletId)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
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
            $payment_method = PaymentMethod::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $payment_method->id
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
            $payment_method = PaymentMethod::whereId($id)->first();
            $payment_method->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $payment_method->id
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
            PaymentMethod::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Data
    public function quotationFetch(Request $req)
    {
        try {

            // Query Data
            $data = PaymentMethod::where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
