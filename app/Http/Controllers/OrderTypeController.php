<?php

namespace App\Http\Controllers;

use App\Models\OrderType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OrderTypeController extends Controller
{
        // Get All Data
        public function indexGeneral()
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

        // Get All Data Kasair
        public function indexKasair()
        {
            try {
    
                // Query Data
                $data = OrderType::where('is_kasair','=',1)->get();
    
                // Return JSON
                return response()->json($data);
    
            } catch (\Exception $e) {
    
                // Return Exception Message
                return response()->json($e->getMessage(), 500);
    
            }
        }
}
