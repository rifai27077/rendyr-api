<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\StockJournal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class InventoryController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_id' => 'required|numeric|exists:App\Models\Product,id',
            'quantity' => 'required|numeric',
            'unit_price' => 'required|numeric'
        ]);
    }


    // Index Page Table
    public function index(Request $req)
    {
        try {
            // Query Data
            $data = Inventory::has('productMaterial')->where('outlet_id', $req->outlet_id);

            if($req->has('maintain_stock') && $req->maintain_stock != ''){
                $data = $data->whereHas('productMaterial', function(Builder $query) {
                    $query->whereHas('productXProductMaterial', function(Builder $q) {
                        $q->whereHas('product', function(Builder $item){
                            $item->where('maintain_stock', 1);
                        });
                    });
                });
            }

            $data = $data->orderBy('created_at', 'DESC')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'inventory';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('stock_with_uom', function ($data) {
                    return $data->quantity . ' ' . $data->uom->name;
                })
                ->addColumn('minimal_stock', function ($data) {
                    return $data->productMaterial->min_stock . ' ' . $data->uom->name;
                })
                ->addColumn('min_stock', function ($data) {
                    return $data->productMaterial->min_stock ?? 1;
                })
                ->addColumn('material_name', function ($data) {
                    return $data->productMaterial->name;
                })
                ->addColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price, 0, null, '.');
                })
                ->addColumn('stock', function ($data) {
                    return $data->quantity;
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


    // Get 1 Row Data - Detail Page
    public function get($id)
    {
        try {

            // Query Data
            $data = Inventory::whereId($id)->has('productMaterial')->with('productMaterial')->with('productMaterial.uom')->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get All Product for Select Option - Update Page
    public function fetchProduct()
    {
        try {

            // Query Data
            $data = Product::has('inventory')->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function fetchProductByOutlet(Request $req)
    {
        try {

            // Query Data
            $data = ProductMaterial::has('inventory')->with('inventory')->where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Material History
    public function materialHistory(Request $req, $product_material_id)
    {
        try {
            $data = StockJournal::where([
                ['outlet_id', $req->outlet_id],
                ['product_material_id', $product_material_id]
            ])->orderBy('created_at', 'DESC')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('quantity', function ($data) {
                    if (fmod($data->quantity, 1) != 0.00) {
                        return number_format($data->quantity, 1) . ' ' . $data->productMaterial->uom->name;
                    } else {
                        return intval($data->quantity) . ' ' . $data->productMaterial->uom->name;
                    }
                })
                ->addColumn('product_material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('source_name', function ($data) {
                    if ($data->source_ref == 0) return 'Pembelian Stok';
                    else if ($data->source_ref == 1) return 'Pengeluaran Stok';
                    else if ($data->source_ref == 2) return 'Kasir';
                    else return '';
                })
                ->addColumn('note', function ($data) {
                    return $data->po->description ?? 'Tidak ada catatan';
                })
                ->addColumn('status', function ($data) {
                    return $data->in_out == 0 ? 'Masuk' : 'Keluar';
                })
                ->make(true);
        } catch (\Exception $e) {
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
            $inventory = Inventory::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data',
                'id' => $inventory->id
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
            $inventory = Inventory::whereId($id)->first();
            $inventory->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data',
                'id' => $inventory->id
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
            Inventory::whereId($id)->delete();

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
