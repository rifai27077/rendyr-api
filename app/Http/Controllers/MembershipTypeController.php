<?php

namespace App\Http\Controllers;

use App\Models\MembershipType;

class MembershipTypeController extends Controller
{

    // Fetch
    public function fetch()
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
