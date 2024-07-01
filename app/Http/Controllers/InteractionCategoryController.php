<?php

namespace App\Http\Controllers;

use App\Models\InteractionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class InteractionCategoryController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|min:3',
            'description' => 'nullable'
        ]);
    }


    // Get All Data
    // public function index(Request $req)
    // {
    //     try {

    //         // Query Data
    //         $data = InteractionCategory::all();
    //         return DataTables::of($data)
    //         ->addIndexColumn()
    //         ->addColumn('action', function($data) use($req) {
    //             $url = 'interaction-category';
    //             $outlet_id = $req->outlet_id;
    //             return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
    //         })
    //         ->editColumn('created_at', function($data) {
    //             return date('d-m-Y', strtotime($data->created_at));
    //         })

    //         ->rawColumns(['action'])
    //         ->make(true);

    //     } catch (\Exception $e) {

    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);

    //     }
    // }


    // Get Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = InteractionCategory::all();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {

            // Query Data
            $data = InteractionCategory::where([
                ['id', $id]
            ])->first();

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
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            $vehicle = InteractionCategory::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $vehicle->id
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
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Data
            $vehicle = InteractionCategory::whereId($id)->first();
            $vehicle->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $vehicle->id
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
            InteractionCategory::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
