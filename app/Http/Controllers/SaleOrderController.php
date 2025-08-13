<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Models\Inventory;
use App\Models\SaleOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SaleOrderController extends Controller
{

    // Validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'customer_id' => 'nullable',
            'product_material_id' => 'required|numeric|exists:App\Models\ProductMaterial,id',
            'so_date' => 'required|date',
            'so_number' => 'nullable',
            'quantity' => 'required|numeric',
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attribute harus berupa angka',
        ], [
            'product_material_id' => 'produk',
            'so_date' => 'tanggal',
            'quantity' => 'jumlah'
        ]);
    }

    // Get All Data
    public function getRecipeDataTable(Request $req)
    {
        try {
            $data = SaleOrder::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            });
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('po_date', [$req->startDate, $req->endDate]);
            }
            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'sale-order';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('type', function ($data) {
                    return $data->productMaterial->productXProductMaterial->product->is_retail == 0 ? 'Bahan Baku' : 'Material Produk';
                })
                ->addColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price);
                })
                ->editColumn('so_date', function ($data) {
                    return date('d-m-Y', strtotime($data->so_date));
                })
                ->editColumn('quantity', function ($data) {
                    return $data->quantity . ' ' . $data->productMaterial->uom->name;
                })
                ->editColumn('total_amount', function ($data) {
                    return 'Rp ' . number_format($data->total_amount);
                })
                ->addColumn('customer_name', function ($data) {
                    return $data->customer->name ?? '';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSumRecipe(Request $req)
    {

        $data = SaleOrder::selectRaw('SUM(total_amount) as total_amount')->where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            $query->where('is_retail', 0);
        });
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereBetween('po_date', [$req->startDate, $req->endDate]);
        }
        return response()->json($data->get());
    }

    public function getMaterialDataTable(Request $req)
    {
        try {
            $data = SaleOrder::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            });
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('po_date', [$req->startDate, $req->endDate]);
            }
            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'sale-order';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('type', function ($data) {
                    return $data->productMaterial->productXProductMaterial->product->is_retail == 0 ? 'Bahan Baku' : 'Material Produk';
                })
                ->addColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price);
                })
                ->editColumn('so_date', function ($data) {
                    return date('d-m-Y', strtotime($data->so_date));
                })
                ->editColumn('quantity', function ($data) {
                    return $data->quantity . ' ' . $data->productMaterial->uom->name;
                })
                ->editColumn('total_amount', function ($data) {
                    return 'Rp ' . number_format($data->total_amount);
                })
                ->addColumn('customer_name', function ($data) {
                    return $data->customer->name ?? '';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSumMaterial(Request $req)
    {
        $data = SaleOrder::selectRaw('SUM(total_amount) as total_amount')->where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            $query->where('is_retail', 1);
        });
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereBetween('po_date', [$req->startDate, $req->endDate]);
        }
        return response()->json($data->get());
    }

    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = SaleOrder::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('productMaterial', 'productMaterial.uom', 'customer', 'productMaterial.productThroughProductXProductMaterial')->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
    public function store(Request $req)
    {
        // dd('sadasd');
        // Validasi Data
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            if ($req->has('unit_price') && $req->unit_price == "") {
                $req->unit_price = 0;
            }
            // Query Insert Data
            $inventory = Inventory::where('product_material_id', $req->product_material_id)->first();
            $customer_id = null;
            if ($req->has('customer_id')) {
                $customer_id = $req->customer_id;
            }
            
            if($customer_id){
                
            }

            // dd($inventory);
            $so = new SaleOrder;
            $so->outlet_id = $req->outlet_id;
            $so->customer_id = $customer_id;
            $so->product_material_id = $req->product_material_id;
            $so->so_date = $req->so_date;
            $so->so_number = $req->so_number;
            $so->quantity = $req->quantity;
            $so->unit_price = $inventory->unit_price ?? 0;
            $so->total_amount = ($so->unit_price * $req->quantity);
            $so->description = $req->has('description') ? $req->description : '';
            $so->save();
            StockJournalHelper::storeFromSo($so);
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $so->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            if ($req->unit_price == "") {
                $req->unit_price = 0;
            }
            // Query Insert Data
            $so = DB::transaction(function () use ($req, $id) {
                $inventory = Inventory::where('product_material_id', $req->product_material_id)->first();
                $so = SaleOrder::whereId($id)->first();
                $so->outlet_id = $req->outlet_id;
                $so->customer_id = $req->has('customer_id') ? $req->customer_id : null;
                $so->product_material_id = $req->product_material_id;
                $so->so_date = $req->so_date;
                $so->so_number = $req->so_number;
                $so->quantity = $req->quantity;
                $so->unit_price = $inventory->unit_price ?? 0;
                $so->total_amount = ($so->unit_price * $req->quantity);
                $so->description = $req->has('description') ? $req->description : "";
                $so->save();
                // Update Inventory
                $inventory = Inventory::where('product_material_id', $req->product_material_id)->first();
                $inventory->quantity = ($inventory->quantity + $inventory->quantity - $req->quantity);
                return $so;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $so->id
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
            // Get Po By Id
            $so = SaleOrder::whereId($id)->first();
            DB::transaction(function () use ($so) {
                // Undo Inventory Quantity
                $inventory = Inventory::where('product_material_id', $so->product_material_id)->first();
                $inventory->quantity = ($inventory->quantity + $so->quantity);
                $inventory->save();
                // Delete Po
                $so->delete();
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
