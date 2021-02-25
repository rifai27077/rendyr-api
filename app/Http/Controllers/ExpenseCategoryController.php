<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{

    public function fetch()
    {
        try {

            // Query Data
            $data = ExpenseCategory::all();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

    public function get(Request $req)
    {
        try {

            // Query Data
            $data = ExpenseCategory::where('id',$req->id)->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }


    public function fetchGeneralCategories()
    {
        try {

            // Query Data
            $data = ExpenseCategory::where('is_general', 1)->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}