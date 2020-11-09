<?php

namespace App\Http\Controllers;

use App\Models\Workstate;

class WorkstateController extends Controller
{

    // Get Order Workstate Type Data
    public function fetchOrderWorkstate()
    {
        try {
            
            // Query Data
            $data = Workstate::where('workstate_type_id', 1)->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Delivery Workstate Type Data
    public function fetchDeliveryWorkstate()
    {
        try {
            
            // Query Data
            $data = Workstate::where('workstate_type_id', 2)->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Service Workstate Type Data
    public function fetchServiceWorkstate()
    {
        try {
            
            // Query Data
            $data = Workstate::where('workstate_type_id', 3)->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}