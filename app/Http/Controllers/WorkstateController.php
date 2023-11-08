<?php

namespace App\Http\Controllers;

use App\Models\Workstate;
use Illuminate\Http\Request;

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

    // Get Reservation Workstate Type Data
    public function fetchReservationWorkstate(Request $req)
    {
        try {

            if ($req->has('modal_order') && $req->modal_order == "true") {
                // Query Data
                $data = Workstate::where('workstate_type_id', 4)->get();
            } else {
                // Query Data
                $data = Workstate::where('workstate_type_id', 4)->get()->map(function ($item) {
                    $arr = [];
                    $fill = (object) [
                        'key' => $item->id,
                        'value' => $item->name
                    ];
                    array_push($arr, $fill);
                    return $arr;
                });
            }

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch pickup
    public function fetchPickupWorkstate(Request $req)
    {
        $data = Workstate::select('id', 'name')->where('workstate_type_id', 6)->get();
        return response()->json($data);
    }

}
