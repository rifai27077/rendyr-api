<?php

namespace App\Http\Controllers;

use App\Http\Requests\PickupAndDeliveryOrderRequest;
use App\Models\Customer;
use App\Models\OrderType;
use App\Rules\EmailUnique;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class OrderTypeController extends Controller
{

    // Get All Data (General)
    public function fetchGeneral(Request $req)
    {
        $data = new OrderType;
        if ($req->has('mode_id') && ($req->mode_id != 1 && $req->mode_id != 2))
            $data = $data->whereHas('modeXOrderTypes', function (Builder $query) use ($req) {
                $query->where('mode_id', $req->mode_id);
            });
        $data = $data->orderBy('order')->get();
        return response()->json($data);
    }

    // Get All Data (Kasair)
    public function fetchKasair()
    {
        try {
            // Query Data
            $data = OrderType::where('is_kasair', 1)->orderBy('order')->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Delivery Validation
    public function deliveryValidation(Request $req)
    {
        // Validate
        $validator = Validator::make($req->all(), [
            'customer_id' => 'required|numeric',
            'customer_name' => 'required',
            'customer_phone' => 'required|numeric',
            'customer_address' => 'required|min:5',
            'agent_id' => 'nullable|exists:App\Models\User,id',
            'vehicle_id' => 'nullable',
            'postal_fee' => 'nullable|numeric',
            'city' => 'required',
            'description' => 'nullable',
            'no_shipping' => 'numeric'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'customer_address.min' => ":attribute minimal 5 karakter huruf"
        ], [
            'customer_name' => 'Nama penerima',
            'customer_phone' => 'Telepon',
            'customer_address' => 'Alamat',
            'agent_id' => 'Agen pengirim',
            'postal_fee' => 'Ongkos kirim',
            'city' => 'Kota',
            'no_shipping' => 'Nomor pengiriman'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        return response()->json([
            'title' => 'success',
            'message' => 'validated'
        ]);
    }

    // Service Validation
    public function serviceValidation(Request $req)
    {
        // Validate
        $validator = Validator::make($req->all(), [
            'customer_id' => 'nullable|numeric',
            'workstate_id' => 'required|exists:App\Models\Workstate,id',
            'customer_name' => 'required',
            'receive_date' => 'required|date',
            'receive_time' => 'required',
            'taker_name' => 'nullable',
            'finish_date' => [Rule::requiredIf($req->has('workstate_id') && ($req->workstate_id == 7 || $req->workstate_id == 8)), 'date'],
            'finish_time' => [Rule::requiredIf($req->has('workstate_id') && ($req->workstate_id == 7 || $req->workstate_id == 8))],
            'take_date' => [Rule::requiredIf($req->has('workstate_id') && ($req->workstate_id == 8)), 'date'],
            'take_time' => [Rule::requiredIf($req->has('workstate_id') && ($req->workstate_id == 8))],
        ], [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
        ], [
            'workstate_id' => 'Status',
            'customer_name' => 'Penerima',
            'receive_date' => 'Tgl diterima',
            'receive_time' => 'Waktu diterima',
            'finish_date' => 'Tgl selesai',
            'finish_time' => 'Waktu selesai',
            'take_date' => 'Tgl diambil',
            'take_time' => 'Waktu diambil'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        return response()->json([
            'title' => 'success',
            'message' => 'validated'
        ]);
    }

    public function pickupValidation(PickupAndDeliveryOrderRequest $req)
    {
        return response()->json([
            'title' => 'success',
            'message' => 'validated'
        ]);
    }

    public function reservationValidation(Request $req)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'customer_id' => 'nullable',
            'reservation_date' => 'required|date',
            'reservation_end_date' => 'required|date',
            'time_begin' => 'required',
            'time_end' => 'required',
            'customer_name' => 'required',
            'customer_phone' => 'required|numeric',
            'customer_email' => ['nullable', 'email:rfc,dns', new EmailUnique($req->outlet_id, new Customer())],
        ];
        if ($req->has('save_customer') && $req->save_customer == 1) {
            $rules['customer_email'] = 'nullable|email:rfc,dns|unique:customers,email,NULL,id,deleted_at,NULL';
        } else {
            $rules['customer_email'] = 'nullable';
        }
        $validator = Validator::make($req->all(), $rules, [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'after' => ':attribute tidak boleh kemarin',
        ], [
            'reservation_date' => 'Tgl reservasi',
            'reservation_end_date' => 'Tgl selesai',
            'time_begin' => 'Waktu mulai',
            'time_end' => 'Waktu selesai',
            'customer_name' => 'Nama pelanggan',
            'customer_phone' => 'Telepon'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        return response()->json([
            'title' => 'success',
            'message' => 'validated'
        ]);
    }
}
