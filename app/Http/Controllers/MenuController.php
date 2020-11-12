<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{




    // Get All Data
    public function index()
    {
        try {

            // Query Data
            $data = Menu::all();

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
            $data = Menu::where('is_master','=',1)->orderBy('order','asc')->get();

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
            $data = Menu::where('is_master','=',0)->orderBy('order','asc')->get();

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
            $data = Menu::where('is_master','=',2)->orderBy('order','asc')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function get_message()
    {
        try {

            // Query Data
            $data = Menu::where('is_master','=',3)->orderBy('order','asc')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function get_table()
    {
        try {

            // Query Data
            $data = Menu::where('is_master','=',4)->orderBy('order','asc')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }




    // Get 1 Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Menu::findOrFail($id);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_master' => 'required|numeric',
            'navigation_to' => 'required|string'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Berhasil
        try {
       
            // Query Insert Data
            $menu = new Menu;
            $menu->name = $req->name;
            $menu->description = $req->description;
            $menu->is_master = $req->is_master;
            $menu->navigation_to = $req->navigation_to;
            $menu->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data'
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_master' => 'required|numeric',
            'navigation_to' => 'required|string'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Data
            Menu::whereId($id)->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data'
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            Menu::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data'
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}
