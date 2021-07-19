<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProductCategoryController extends Controller
{

    // Validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit'
        ], [
            'name' => 'nama',
        ]);
    }

    // Get All Data
    public function index(Request $req)
    {
        try {
            // Query Data
            $data = ProductCategory::where('outlet_id', $req->outlet_id)->orderBy('created_at', 'DESC')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'product-category';
                    $outlet_id = $req->outlet_id;
                    $purpose = $req->purpose;
                    return view('component.product_category_action_column', compact('data', 'url', 'outlet_id', 'purpose'))->render();
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Data
    public function fetch(Request $req)
    {
        try {
            // Query Data
            $data = ProductCategory::where('outlet_id', $req->outlet_id)->get();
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
            $data = ProductCategory::where([
                ['outlet_id', $req->outlet_id],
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
            $category = ProductCategory::create($req->all());
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $category->id,
                'name' => $category->name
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
            $category = ProductCategory::whereId($id)->first();
            $category->update($req->except('_method'));
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $category->id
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
            DB::transaction(function () use ($id) {
                // Delete Data
                ProductCategory::whereId($id)->delete();
                // Also Delete Product
                Product::where('product_category_id', $id)->delete();
            });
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
