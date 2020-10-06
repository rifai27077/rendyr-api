<?php

namespace App\Http\Controllers;


use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{

    // Construktor
    public function __construct()
    {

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


    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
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

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            $payment = new Payment;
            $payment->outlet_id = $req->outlet_id;
            $payment->code = $req->code;
            $payment->order_id = $req->order_id;
            $payment->payment_type_id = $req->payment_type_id;
            $payment->payment_type_name = $req->payment_type_name;
            $payment->payment_method_id = $req->payment_method_id;
            $payment->payment_method_name = $req->payment_method_name;
            $payment->customer_id = $req->customer_id;
            $payment->customer_name = $req->customer_name;
            $payment->amount = $req->amount;
            $payment->save();

            // Return Success Message
            return response()->json("Berhasil Insert Data!");

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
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

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Data
            Payment::whereId($id)->update($req->all());

            // Return Success Message
            return response()->json("Berhasil Update Data!");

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
            return response()->json("Berhasil Hapus Data!");

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}
