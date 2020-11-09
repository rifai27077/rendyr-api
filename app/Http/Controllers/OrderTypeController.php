<?php

namespace App\Http\Controllers;

use App\Models\OrderType;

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
    
}
