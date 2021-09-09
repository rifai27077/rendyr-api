<?php

namespace App\Http\Controllers;

use App\Models\ProductVariance;
use App\Models\ProductXProductVariance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProductVarianceController extends Controller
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
            $data = ProductVariance::where('outlet_id', $req->outlet_id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'product-variance';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->rawColumns(['action'])
                ->make(true);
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
            $data = ProductVariance::findOrFail($id);
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get All Data
    public function fetch()
    {
        try {
            // Query Data
            $data = ProductVariance::all();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // fetch by product
    public function fetchByProduct(Request $req, $productId)
    {
        $data = ProductVariance::whereHas("productXProductVariance", function (Builder $query) use ($productId) {
            $query->where('product_id', $productId);
        })->get()->transform(function (ProductVariance $item) {
            $item['additional_price'] = $item->productXProductVariance->additional_price ?? 0;
            return $item;
        });
        // remove unused data
        $data = $data->map(function ($item) {
            return collect($item)->forget('product_x_product_variance');
        });
        // return JSON
        return response()->json($data, 200);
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
            $product_variance = ProductVariance::create($req->all());
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data',
                'id' => $product_variance->id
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
            $product_variance = ProductVariance::whereId($id)->first();
            $product_variance->update($req->except('_method'));
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data',
                'id' => $product_variance->id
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
                ProductVariance::whereId($id)->delete();
                ProductXProductVariance::where('product_variance_id', $id)->delete();
            });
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
