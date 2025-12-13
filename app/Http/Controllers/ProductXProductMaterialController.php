<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductXProductMaterialRequest;
use App\Models\Inventory;
use App\Models\ProductMaterialUnit;
use App\Models\ProductXProductMaterial;
use Illuminate\Http\Request;

class ProductXProductMaterialController extends Controller
{

    // get sum of product start price
    public function getProductStartPrice(Request $req, $productId)
    {
        $data = ProductXProductMaterial::select('total_unit_price')
            ->where([
                ['product_id', $productId],
                ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ])->sum('total_unit_price');
        // response
        return response()->json($data);
    }

    // store
    public function store(ProductXProductMaterialRequest $req)
    {
        $inventory = Inventory::where('product_material_id', $req->has('product_material_id') ? $req->product_material_id : 0)->first();
        if (!$inventory)
            return response()->make('', 204);
        $data = new ProductXProductMaterial();
        $data->outlet_id = $req->outlet_id;
        $data->product_id = $req->product_id;
        $data->quantity = $req->quantity;
        $data->total_unit_price = ($inventory->unit_price * $req->quantity);
        $data->product_material_id = $req->product_material_id;

        if ($req->filled('product_material_unit_id')) {
            $data->product_material_unit_id = $req->product_material_unit_id;
            $product_material_unit = ProductMaterialUnit::find($req->product_material_unit_id);
            if (!$product_material_unit)
                return response()->make('', 204);
            $data->total_unit_price = ($product_material_unit->unit_price * $req->quantity);
        }

        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!'
        ]);
    }

    // change usage quantity
    public function changeUsageQuantity(Request $req, $productMaterialId, $productId)
    {
        $data = ProductXProductMaterial::where([
            ['product_id', $productId],
            ['product_material_id', $productMaterialId]
        ])->first();
        if (!$data)
            return response()->make('', 204);
        $data->quantity = $req->quantity;
        $data->total_unit_price = ($req->quantity * $data->productMaterial->inventory->unit_price);

        if ($req->has('product_material_unit_id') && $req->product_material_unit_id != '') {
            $data->product_material_unit_id = $req->product_material_unit_id;
            $product_material_unit = ProductMaterialUnit::find($req->product_material_unit_id);
            if (!$product_material_unit)
                return response()->make('', 204);
            $data->total_unit_price = ($product_material_unit->unit_price * $req->quantity);
        }

        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Jumlah!'
        ]);
    }

    // delete
    public function delete(Request $req, $productMaterialId, $productId)
    {
        $data = ProductXProductMaterial::where([
            ['product_id', $productId],
            ['product_material_id', $productMaterialId]
        ]);
        if (!$data)
            return response()->make('', 204);
        $data->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }
}
