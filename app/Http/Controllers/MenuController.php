<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{

    //Master
    public function get_vendor()
    {
        try {

            // Query Data
            $data = Menu::where('menu_type_id','=',1)->orderBy('order','asc')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    //Master
    public function get_master()
    {
        try {

            // Query Data
            $data = Menu::where('menu_type_id','=',3)->orderBy('order','asc')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function get_sidebar()
    {
        try {

            // Query Data
            $data = Menu::where('menu_type_id','=',2)->orderBy('order','asc')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function get_report()
    {
        try {

            // Query Data
            $data = Menu::where('menu_type_id','=',4)->orderBy('order','asc')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
