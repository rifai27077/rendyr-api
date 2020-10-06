<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProductCategoryController extends Controller
{

    // Construktor
    public function __construct()
    {

    }


    // Get All Data
    public function index()
    {
        try {

            // Query Data
            $data = ProductCategory::all();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                $url = 'product-category';
                return view('component.action_column', compact('data', 'url'))->render();
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    
    // Get Data
    public function fetch()
    {
        try {

            // Query Data
            $data = ProductCategory::all();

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
            $data = ProductCategory::findOrFail($id);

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
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            ProductCategory::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!'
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
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Data
            $category = ProductCategory::findOrFail($id);
            $category->outlet_id = $req->outlet_id;
            $category->name = $req->name;
            $category->description = $req->description;
            $category->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!'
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
            ProductCategory::whereId($id)->delete();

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
