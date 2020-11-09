<?php

namespace App\Http\Controllers;

use App\Models\Bank;

class BankController extends Controller
{

    // Get All Bank Data
    public function fetch()
    {
        try {

            // Query Data
            $data = Bank::all();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}