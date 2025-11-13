<?php

namespace App\Http\Controllers;

use App\Helpers\UomConversionHelper;
use App\Http\Requests\ProductPriceRequest;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProductPriceController extends Controller
{
    // material unit datatable
    public function getDataTable(Request $req)
    {
        $data = ProductPrice::query()->with('product');

        if ($req->has('product_material_id') && $req->product_material_id != '')
            $data = $data->where('product_material_id', $req->product_material_id);

        if (!$req->has('order'))
            $data = $data->orderBy('product_material_units.created_at', 'DESC');

        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('unit_price', function ($data) {
                return number_format($data->unit_price, 2, ',', '.');
            })
            ->make(true);
    }

    public function get($id)
    {
        $data = ProductPrice::with(['product:id,sales_price'])->find($id);
        if (!$data)
            return response()->make('', 204);

        return response()->json($data);
    }

    public function fetch(Request $req)
    {
        $data = ProductPrice::with(['product:id,sales_price'])->where('outlet_id', $req->outlet_id);

        if ($req->has('product_id') && $req->product_id != '')
            $data = $data->where('product_id', $req->product_id);

        $data = $data->get();

        return response()->json($data);
    }

    public function store(ProductPriceRequest $req)
    {
        $product_price = DB::transaction(function () use ($req) {
            // Query Insert Data
            $product_price = new ProductPrice();
            $product_price->outlet_id = $req->outlet_id;
            $product_price->product_id = $req->product_id;
            $product_price->min_quantity = $req->min_quantity;
            $product_price->price = str_replace(['.', ','], ['', ''], $req->price);
            $product_price->save();

            return $product_price;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $product_price->id
        ]);
    }

    // update
    public function update(ProductPriceRequest $req, $id)
    {
        $product_price = DB::transaction(function () use ($req, $id) {
            // Query Update Data
            $product_price = ProductPrice::find($id);
            if (!$product_price)
                return response()->make('', 204);
            $product_price->outlet_id = $req->outlet_id;
            $product_price->product_id = $req->product_id;
            $product_price->min_quantity = $req->min_quantity;
            $product_price->price = str_replace(['.', ','], ['', ''], $req->price);
            $product_price->save();

            return $product_price;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $product_price->id
        ]);
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $product_price = ProductPrice::find($id);
            if (!$product_price)
                return response()->make('', 204);
            $product_price->delete();

            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        });
    }
}
