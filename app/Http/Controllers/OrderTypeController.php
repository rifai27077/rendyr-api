<?php

namespace App\Http\Controllers;

use App\Models\OrderType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class OrderTypeController extends Controller
{

    // Get All Data (General)
    public function fetchGeneral()
    {
        try {

            // Query Data
            $data = OrderType::all();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All Data (Kasair)
    public function fetchKasair()
    {
        try {

            // Query Data
            $data = OrderType::where('is_kasair', 1)->get();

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
            'customer_phone' => 'required|numeric|digits:12',
            'customer_email' => 'nullable',
            'customer_address' => 'required|min:5',
            'agent_id' => 'required|exists:App\Models\User,id',
            'vehicle_id' => 'nullable',
            'postal_fee' => 'nullable|numeric',
            'city' => 'required',
            'description' => 'nullable',
            'no_shipping' => 'numeric'
        ]);

        if ($validator->fails()) {  // Fails
            return response()->json($validator->errors(), 422);
        } else {    // Succeed
            return response()->json('validated');
        }
    }

    // Delivery Validation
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
            'customer_phone' => [Rule::requiredIf(($req->save_customer == 1))],
            'finish_date' => [Rule::requiredIf($req->workstate_id == 7 || $req->workstate_id == 8), 'date'],
            'finish_time' => [Rule::requiredIf($req->workstate_id == 7 || $req->workstate_id == 8)],
            'take_date' => [Rule::requiredIf($req->workstate_id == 8), 'date'],
            'take_time' => [Rule::requiredIf($req->workstate_id == 8)],
        ]);

        if ($validator->fails()) {  // Fails
            return response()->json($validator->errors(), 422);
        } else {    // Succeed
            return response()->json($req->all());
        }
    }

}
