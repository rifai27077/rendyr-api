<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductMaterialRequest;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\ProductMaterialUnit;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ProductXProductMaterial;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProductMaterialUnitController extends Controller
{
     // material unit datatable
    public function getMaterialUnitDataTable(Request $req)
    {
        $data = ProductMaterialUnit::has('productMaterial')
            ->select('product_materials.*')
            ->where([
                ['product_materials.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['product_materials.is_bundle', 0],
                ['product_materials.is_retail', 1]
            ]);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data = $data->whereDate('product_materials.created_at', '>=', $req->startDate)
                ->whereDate('product_materials.created_at', '<=', $req->endDate);
        // excepts
        if ($req->has('excepts') && $req->excepts != '')
            $data = $data->whereNotIn('product_materials.id', $req->excepts);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('product_materials.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('maintain_stock', function ($data) {
                return $data->productXProductMaterial->product->maintain_stock ?? 0;
            })
            ->addColumn('po_number', function ($data) {
                return $data->purchaseOrder->first()->po_number ?? '';
            })
            ->addColumn('code', function ($data) {
                return $data->productXProductMaterial->product->code ? $data->productXProductMaterial->product->code : null;
            })
            ->addColumn('product_id', function ($data) {
                return $data->productXProductMaterial->product->code ? $data->productXProductMaterial->product->id : null;
            })
            ->editColumn('expired_date', function ($data) {
                if ($data->expired_date) {
                    return date('d-m-Y', strtotime($data->expired_date));
                } else {
                    return '-';
                }
            })
            ->addColumn('is_expired', function ($data) {
                if ($data->expired_date != null) {
                    date('Y-m-d', strtotime($data->expired_date)) <= date('Y-m-d') ? $isExpired = true : $isExpired = false;
                    return $isExpired;
                } else {
                    return false;
                }
            })
            ->make(true);
    }

    public function get(Request $req, $id)
    {
        $data = ProductMaterialUnit::with('uom:id,name'. 'productMaterial:id,name')->find($id);
        if (!$data)
            return response()->make('', 204);
       
        // response
        return response()->json($data);
    }

     public function store(ProductMaterialRequest $req)
    {
        $material = DB::transaction(function () use ($req) {
            // Query Insert Data
            $material = new ProductMaterialUnit;
            $material->outlet_id = $req->outlet_id;
            $material->uom_id = $req->uom_id;
            $material->product_material_id = $req->product_material_id;
            $material->is_smaller = $req->is_smaller;
            $material->conversion_value = $req->conversion_value;
            $material->unit_price = $req->unit_price;
            $material->converted_stock = $req->converted_stock;
            $material->save();

            return $material;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $material->id
        ]);
    }

    // update
    public function update(ProductMaterialRequest $req, $id)
    {
        $material = DB::transaction(function () use ($req, $id) {
            // Query Update Data
            $material = ProductMaterial::find($id);
            if (!$material)
                return response()->make('', 204);
            $material->uom_id = $req->uom_id;
            $material->product_material_id = $req->product_material_id;
            $material->is_smaller = $req->is_smaller;
            $material->conversion_value = $req->conversion_value;
            $material->unit_price = $req->unit_price;
            $material->converted_stock = $req->converted_stock;
            $material->save();

            return $material;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $material->id
        ]);
    }

}