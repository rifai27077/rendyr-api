<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Helpers\UomConversionHelper;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductMaterialUnit;
use App\Models\ProductStockMovement;
use App\Models\ProductXProductMaterial;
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

            $quantityInBase = $req->quantity;
            // $unitPriceInBase = str_replace(['.', ','], ['', ''], $inventory->unit_price ?? 0);
            $unitPriceInBase = $inventory->unit_price ?? 0;

            // Jika pembelian menggunakan satuan konversi
            if ($req->has('product_material_unit_id') && $req->filled('product_material_unit_id')) {
                 dd("gak masuk ke sini");
                $productMaterialUnit = ProductMaterialUnit::find($req->product_material_unit_id);

                if ($productMaterialUnit) {
                    // Jika satuan konversi lebih kecil dari satuan dasar
                    if ($productMaterialUnit->is_smaller == 1) {
                        // contoh: 1 pack = 1000 gr, beli 5 gr → 5 / 1000 = 0.005 pack
                        $quantityInBase = $req->quantity / $productMaterialUnit->conversion_value;
                        $unitPriceInBase = $unitPriceInBase * $productMaterialUnit->conversion_value;
                    } else {
                        // contoh: 1 karton = 12 pack, beli 2 karton → 2 * 12 = 24 pack
                        $quantityInBase = $req->quantity * $productMaterialUnit->conversion_value;
                        $unitPriceInBase = $unitPriceInBase / $productMaterialUnit->conversion_value;
                    }
                }
            }

            $totalAmountInBase = $quantityInBase * $unitPriceInBase;

            // dd($totalAmountInBase, $quantityInBase, $unitPriceInBase, $inventory->unit_price);


            if ($quantityInBase > $inventory->quantity) {
                if ($req->has('product_material_unit_id') && $req->filled('product_material_unit_id')) {
                    $remaining_stock_txt = $productMaterialUnit->converted_stock  . ' ' . $productMaterialUnit->uom->name ?? '';
                } else {
                    $remaining_stock_txt = $inventory->quantity . ' ' . $inventory->productMaterial->uom->name ?? '';
                }
                return response()->json([
                    'title' => 'warning',
                    'message' => 'Stok bahan baku tidak cukup, sisa stok: ' . $remaining_stock_txt
                ]);
            }

            $so = new SaleOrder;
            $so->outlet_id = $req->outlet_id;
            $so->customer_id = $customer_id;
            $so->product_material_id = $req->product_material_id;
            $so->so_date = $req->so_date;
            $so->so_number = $req->has('so_number') ? $req->so_number : '';
            $so->quantity = $quantityInBase;
            $so->unit_price = $inventory->unit_price ?? 0;
            // $so->total_amount = ($so->unit_price * $req->quantity);
            $so->total_amount = $totalAmountInBase;
            $so->description = $req->has('description') ? $req->description : '';
            $so->save();
            StockJournalHelper::storeFromSo($so);

            UomConversionHelper::updateConvertedStock($req->product_material_id);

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

    // makeStockOut
    public function makeStockOut(Request $req)
    {
        // Validasi data
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        return DB::transaction(function () use ($req) {
            try {
                $product_x_product_material = ProductXProductMaterial::where('outlet_id', $req->outlet_id)->where('product_material_id', $req->product_material_id)->orderBy('id', 'ASC')->withTrashed()->first();
                if (!$product_x_product_material) {
                    return response()->json([
                        'title' => 'error',
                        'message' => 'Bahan baku tidak ditemukan'
                    ]);
                }

                // Ambil produk
                $product = Product::with([
                    'productXProductMaterials.productMaterial.inventory',
                    'productXProductMaterials.productMaterialUnit'
                ])->find($product_x_product_material->product_id);

                if (!$product) {
                    return response()->json([
                        'title' => 'error',
                        'message' => 'Produk tidak ditemukan'
                    ], 404);
                }

                // Ambil stok produk jadi dari inventory
                $productInventory = Inventory::where('product_material_id', $req->product_material_id)->first();
                $availableStock = $productInventory ? $productInventory->quantity : 0;

                if ($availableStock < $req->quantity) {
                    return response()->json([
                        'title' => 'error',
                        'message' => 'Stok produk tidak cukup.'
                    ], 400);
                }

                // Buat sale order
                $so = new SaleOrder;
                $so->outlet_id = $req->outlet_id;
                $so->customer_id = $req->has('customer_id') ? $req->customer_id : null;
                $so->product_material_id = $req->product_material_id;
                $so->so_date = $req->so_date;
                $so->so_number = $req->has('so_number') ? $req->so_number : '';
                $so->quantity = $req->quantity;
                $so->unit_price = $productInventory->unit_price ?? 0;
                $so->total_amount = $so->unit_price * $req->quantity;
                $so->description = $req->has('description') ? $req->description : '';
                $so->save();

                // Kurangi stok produk jadi
                $productInventory->quantity -= $req->quantity;
                $productInventory->save();

                ProductStockMovement::create([
                    'outlet_id' => $req->outlet_id,
                    'product_id' => $product->id,
                    'quantity' => -$req->quantity,
                    'type' => 'sale',
                    'reference_id' => $so->id,
                    'reference_table' => 'sale_orders',
                    'description' => $req->description ?? 'Produk keluar',
                ]);


                // Kurangi stok bahan baku jika ada
                foreach ($product->productXProductMaterials as $pxpm) {
                    $requiredQty = $pxpm->quantity * $req->quantity; // dalam satuan resep
                    $pmu = $pxpm->productMaterialUnit;

                    if ($pmu) {
                        if ($pmu->is_smaller) {
                            // unit resep lebih kecil dari inventory → bagi conversion_value
                            $requiredQtyInInventoryUnit = $requiredQty / $pmu->conversion_value;
                        } else {
                            // unit resep lebih besar dari inventory → kalikan conversion_value
                            $requiredQtyInInventoryUnit = $requiredQty * $pmu->conversion_value;
                        }
                    } else {
                        // pakai satuan dasar inventory
                        $requiredQtyInInventoryUnit = $requiredQty;
                    }

                    $materialInventory = $pxpm->productMaterial->inventory;
                    if (!$materialInventory) throw new \Exception("Inventory bahan baku {$pxpm->productMaterial->name} tidak ditemukan.");

                    if ($materialInventory->quantity < $requiredQtyInInventoryUnit) {
                        throw new \Exception("Stok bahan baku {$pxpm->productMaterial->name} tidak cukup.");
                    }

                    $materialInventory->quantity -= $requiredQtyInInventoryUnit;
                    $materialInventory->save();

                    ProductStockMovement::create([
                        'outlet_id' => $req->outlet_id,
                        'product_id' => $pxpm->product_material_id,
                        'quantity' => -$requiredQtyInInventoryUnit,
                        'type' => 'consume_material',
                        'reference_id' => $so->id,
                        'reference_table' => 'sale_orders',
                        'description' => "Konsumsi bahan baku untuk produk keluar: {$product->name}",
                    ]);

                    // Update converted stock bahan baku ini
                    UomConversionHelper::updateConvertedStock($pxpm->product_material_id);
                }

                // Simpan journal
                StockJournalHelper::storeFromSo($so);

                return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil mengeluarkan stok produk!',
                    'id' => $so->id
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'title' => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }
        });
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
