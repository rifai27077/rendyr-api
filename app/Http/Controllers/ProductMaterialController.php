<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\ProductMaterial;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ProductXProductMaterial;
use Yajra\DataTables\Facades\DataTables;

class ProductMaterialController extends Controller
{

    // Select Product Material Pop Up
    public function selectProductMaterial(Request $req)
    {
        try {

            // Query Data
            $data = ProductMaterial::whereDoesntHave('productXProductMaterial', function(Builder $query) use($req) {
                $query->where('product_id', '=', $req->id);
            })->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->removeColumn('id')
                ->editColumn('sales_price', function($data) {
                    return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('action', function($data) use($req) {
                    $purpose = 'select';
                    $productId = $req->id;
                    return view('component.product_material_action_column', compact('data', 'purpose', 'productId'))->render();
                })
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
	}
	

    // Get Product Material of Product
    public function getProductMaterial($id)
    {
        try {

            // Query Data
            $data = ProductXProductMaterial::where('product_id', $id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->removeColumn('id')
                ->addColumn('sales_price', function($data) {
                    return 'Rp ' . number_format($data->productMaterial->sales_price * $data->quantity, null, null, '.');
                })
                ->addColumn('name', function($data) {
                    return $data->productMaterial->name;
                })
                ->addColumn('description', function($data) {
                    return $data->productMaterial->description;
                })
                ->addColumn('action', function($data) use($id) {
                    $productId = $id;
                    $purpose = 'display';
                    return view('component.product_material_action_column', compact('data', 'productId', 'purpose'))->render();
                })
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
	}
	

    // Store Product Material to `product_x_product_material` Table
    public function storeProductMaterial(Request $req)
    {    
        try {

            // Check Inventory ProductMaterialId
            $checkInventory = Inventory::where('product_id', $req->product_id);
            if ($checkInventory->first()->product_material_id == null) {
                $checkInventory->update(['product_material_id' => $req->product_material_id]);
            }

            // Store Data
            $data = new ProductXProductMaterial;
            $data->outlet_id = 1;
            $data->product_id = $req->product_id;
            $data->quantity = $req->quantity;
            $data->product_material_id = $req->product_material_id;
            $data->save();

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


    // Delete Product Material in `product_x_product_material` Table
    public function deleteProductMaterial(Request $req)
    {
        try {
            // Delete Data
            ProductXProductMaterial::where([
                ['product_id', $req->product_id],
                ['product_material_id', $req->product_material_id]
            ])->delete();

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
