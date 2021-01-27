<?php

namespace App\Http\Controllers;

use App\Models\OrderType;
use Illuminate\Http\Request;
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
            'customer_email' => 'required|email:rfc,dns',
            'customer_address' => 'required|min:5',
            'agent_id' => 'required|exists:App\Models\User,id',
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
            'customer_id' => 'nullable|exists:App\Models\Customer,id',
            'workstate_id' => 'required|exists:App\Models\Workstate,id',
            'receiver_name' => 'required',
            'receive_date' => 'required|date|after:yesterday',
            'receive_time' => 'required',
            'customer_name' => 'required',
            'take_date' => 'nullable|date|after:yesterday',
            'take_time' => 'nullable',
            'finish_date' => 'nullable|date|after:yesterday',
            'finish_time' => 'nullable',
        ]);

        if ($validator->fails()) {  // Fails
            return response()->json($validator->errors(), 422);
        } else {    // Succeed
            return response()->json('validated');
        }
    }
    
}
