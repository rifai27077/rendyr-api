<?php

namespace App\Http\Controllers;

use App\Models\MembershipType;



class TestController extends Controller
{

    public function index()
    {
        try {

            // Query Data
            $data = MembershipType::all();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
