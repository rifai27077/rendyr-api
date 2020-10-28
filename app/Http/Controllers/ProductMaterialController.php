<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\ProductMaterial;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ProductXProductMaterial;
use App\Models\Uom;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ProductMaterialController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'uom_id' => 'required|numeric|exists:App\Models\Uom,id',
            'name' => 'required|min:3',
            'sales_price' => 'required|numeric',
            'description' => 'nullable'
        ]);
    }


    // Index Page Table
    public function index()
    {
        try {

            // Query Data
            $data = ProductMaterial::has('inventory')->get();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                $url = 'product-material';
                return view('component.action_column', compact('data', 'url'))->render();
            })
            ->editColumn('sales_price', function($data) {
                return 'Rp ' . number_format($data->sales_price, null, null, '.');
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


    // Get 1 Data
    public function get($id)
    {
        try {

            // Query Data
            $data = ProductMaterial::findOrFail($id);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All Unit of Measures List
    public function getUom()
    {
        try {

            // Query Data
            $data = Uom::all();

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
            $material = ProductMaterial::create($req->all());

            // Query Insert Inventory
            $inventory = new Inventory;
            $inventory->outlet_id = $req->outlet_id;
            $inventory->uom_id = $req->uom_id;
            $inventory->product_material_id = $material->id;
            $inventory->unit_price = $req->sales_price;
            $inventory->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $material->id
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
            $material = ProductMaterial::whereId($id)->first();
            $material->update($req->except('_method'));
            
            // Update Inventory Table
            $inventory = Inventory::where('product_material_id', $id)->first();
            $inventory->uom_id = $req->uom_id;
            $inventory->unit_price = $req->sales_price;
            $inventory->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $material->id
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
            ProductMaterial::whereId($id)->delete();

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
    

    // Get All For Sale Official Products Which Has Stock
    public function fetch()
    {
        try {

            // Query Data
            $data = ProductMaterial::has('inventory')->with('uom')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Select Product Material Pop Up
    public function selectProductMaterial(Request $req)
    {
        try {

            // Query Data
            $data = ProductMaterial::whereDoesntHave('productXProductMaterial', function(Builder $query) use($req) {
                $query->where('product_id', $req->id);
            })->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->removeColumn('id')
                ->editColumn('sales_price', function($data) {
                    return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('available_stock', function($data) {
                    return $data->inventory->quantity . ' ' . $data->uom->name;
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
                ->editColumn('sales_price', function($data) {
                    return 'Rp ' . number_format($data->productMaterial->sales_price, null, null, '.');
                })
                ->addColumn('name', function($data) {
                    return $data->productMaterial->name;
                })
                ->editColumn('quantity', function($data) {
                    return $data->quantity . ' ' . $data->productMaterial->uom->name;
                })
                ->addColumn('available_stock', function($data) {
                    return $data->productMaterial->inventory->quantity . ' ' . $data->productMaterial->uom->name;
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
            $checkInventory = Inventory::where('product_material_id', $req->product_material_id);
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


    // Set Default Product Material
    public function setDefaultProductMaterial(Request $req)
    {
        try {

            // Update Default Material Data
            $data = ProductXProductMaterial::where('product_id', $req->product_id);
            // Set Default to 0
            $data->update(['is_default' => 0]);
            // Set 1 Material to be default
            $data->where('product_material_id', $req->product_material_id)->update(['is_default' => 1]);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Bahan Utama!'
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }


    // Change Product Material Quantity for Product
    public function changeProductMaterialQuantity(Request $req)
    {
        try {

            // Change Stock Data
            ProductXProductMaterial::where([
                ['product_id', $req->product_id],
                ['product_material_id', $req->product_material_id]
            ])->update(['quantity' => $req->quantity]);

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
