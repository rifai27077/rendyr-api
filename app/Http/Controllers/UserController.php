<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{

    // Get Data
    public function fetch($id)
    {
        try {

            // Query Data
            $data = User::where('outlet_id',$id)->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

    public function get($id)
    {
        try {

            // Query Data
            $data = User::findOrFail($id);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}