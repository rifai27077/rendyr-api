<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductMaterial;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ProductXProductMaterial;
use App\Models\Uom;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ProductMaterialController extends Controller
{

    // Validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'uom_id' => 'required|numeric|exists:App\Models\Uom,id',
            'name' => 'required|min:3',
            'min_stock' => 'required|numeric|min:1',
            'unit_price' => 'required',
            'description' => 'nullable'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
        ], [
            'uom_id' => 'satuan',
            'name' => 'nama',
            'min_stock' => 'stok minimal',
            'unit_price' => 'harga satuan'
        ]);
    }

    // Index Page Table
    public function getRecipeDataTable(Request $req)
    {
        try {
            $data = ProductMaterial::has('inventory')
                ->where('outlet_id', $req->outlet_id);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            $data = $data->where([
                ['is_retail', 0],
                ['is_bundle', 0],
            ])->orderBy('created_at', 'DESC')
                ->get();
            // Query Data
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'product-material';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->editColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->inventory->unit_price, 0, null, '.');
                })
                ->addColumn('minimal_stock', function ($data) {
                    return $data->min_stock . ' ' . $data->uom->name;
                })
                ->editColumn('expired_date', function ($data) {
                    if ($data->expired_date) {
                        return date('d-m-Y', strtotime($data->expired_date));
                    } else {
                        return '-';
                    }
                })
                ->addColumn('stock', function ($data) {
                    if (fmod($data->inventory->quantity, 1) !== 0.00) {
                        return number_format($data->inventory->quantity, 1);
                    } else {
                        return intval($data->inventory->quantity);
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
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMaterialDataTable(Request $req)
    {
        try {
            $data = ProductMaterial::has('inventory')->has('productThroughProductXProductMaterialManageStock')
                ->where('outlet_id', $req->outlet_id);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            if ($req->has('excepts') && $req->excepts != '') {
                $data->whereNotIn('id', $req->excepts);
            }
            $data = $data->where([
                ['is_bundle', 0],
                ['is_retail', 1]
            ])->orderBy('created_at', 'DESC')
                ->get();
            // Query Data
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'product-material';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->editColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->inventory->unit_price, 0, null, '.');
                })
                ->addColumn('minimal_stock', function ($data) {
                    return $data->min_stock . ' ' . $data->uom->name;
                })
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
                ->addColumn('stock', function ($data) {
                    if (fmod($data->inventory->quantity, 1) !== 0.00) {
                        return number_format($data->inventory->quantity, 1);
                    } else {
                        return intval($data->inventory->quantity);
                    }
                })
                ->addColumn('display_stock', function ($data) {
                    if (fmod($data->inventory->quantity, 1) !== 0.00) {
                        return number_format($data->inventory->quantity, 1) . ' ' . $data->uom->name;
                    } else {
                        return intval($data->inventory->quantity) . ' ' . $data->uom->name;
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
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {
            $data = ProductMaterial::with('uom:id,name', 'inventory:product_material_id,unit_price,quantity')->find($id);
            if (!$data) {
                return response()->make('', 204);
            }
            $data->is_retail = $data->productXProductMaterial->product->is_retail ?? 0;
            $data->image = $data->productXProductMaterial->product->image ?? 'default-product.svg';
            $data->inventory->quantity = fmod($data->inventory->quantity, 1) == 0.00 ? intval($data->inventory->quantity) : number_format($data->inventory->quantity, 1);
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get all product name
    public function getMaterial(Request $req)
    {
        try {
            // Query Data
            $data = ProductMaterial::has('inventory')->where([
                ['outlet_id', $req->outlet_id],
                ['is_bundle', 0]
            ])->whereHas('productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getReceipe(Request $req)
    {
        try {
            // Query Data
            $data = ProductMaterial::has('inventory')->where([
                ['outlet_id', $req->outlet_id],
                ['is_bundle', 0],
                ['is_retail', 0]
            ])->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Product of Product Material DataTable
    public function getProductOfProductMaterialDataTable(Request $req, $id)
    {
        try {
            // Get Data
            $data = Product::whereHas('productXProductMaterials', function (Builder $query) use ($id) {
                $query->where('product_material_id', $id);
            })->get();
            // Return DataTable
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('selling_type_name', function ($data) {
                    return $data->sellingType->name;
                })
                ->addColumn('product_image', function ($data) use ($req) {
                    $image = $req->getSchemeAndHttpHost() . '/image/product/' . $data->image;
                    return view('component.image_column', compact('image'));
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Unit of Measures List
    public function getUom(Request $req)
    {
        try {
            // Query Data
            $data = Uom::where('id', '!=', 6)->get();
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
            $material = DB::transaction(function () use ($req) {
                // Query Insert Data
                $material = new ProductMaterial;
                $material->outlet_id = $req->outlet_id;
                $material->uom_id = $req->uom_id;
                $material->is_bundle = 0;
                $material->is_retail = 0;
                $material->name = $req->name;
                $material->min_stock = $req->min_stock;
                if ($req->expired_date != '') {
                    $material->expired_date = $req->expired_date;
                }
                $material->description = $req->description;
                $material->save();
                // Query Insert Inventory
                $inventory = new Inventory;
                $inventory->outlet_id = $req->outlet_id;
                $inventory->uom_id = $req->uom_id;
                $inventory->product_material_id = $material->id;
                $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
                $inventory->save();
                return $material;
            });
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
            $material = DB::transaction(function () use ($req, $id) {
                // Query Update Data
                $material = ProductMaterial::whereId($id)->first();
                $material->name = $req->name;
                $material->uom_id = $req->uom_id;
                $material->min_stock = $req->min_stock;
                if ($req->expired_date == '') {
                    $material->expired_date = null;
                } else {
                    $material->expired_date = $req->expired_date;
                }
                $material->description = $req->description;
                $material->save();
                // Update Inventory Table
                $inventory = Inventory::where('product_material_id', $id)->first();
                $inventory->uom_id = $req->uom_id;
                $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
                $inventory->save();
                return $material;
            });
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
            $productXProductMaterial = ProductXProductMaterial::where('product_material_id', $id)->first();
            if (!empty($productXProductMaterial)) {
                if ($productXProductMaterial->product->is_retail == 1) {
                    // Delete Product if is_retail = 1
                    Product::whereId($productXProductMaterial->product->id)->delete();
                } else {
                    // Prevent Delete
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Tidak dapat menghapus, karena bahan baku sudah digunakan oleh produk!'
                    ]);
                }
            }
            DB::transaction(function () use ($id) {
                // Delete ProductMaterial
                ProductMaterial::whereId($id)->delete();
                // Delete ProductXProductMaterial
                ProductXProductMaterial::where('product_material_id', $id)->delete($id);
                // Delete Inventory
                Inventory::where('product_material_id', $id)->delete($id);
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

    // Get All For Sale Official Products Which Has Stock
    public function fetch(Request $req)
    {
        try {
            // Query Data
            $data = ProductMaterial::has('inventory')->with('uom')->with('inventory')->where([
                ['outlet_id', $req->outlet_id],
            ])->get();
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
            $data = ProductMaterial::where([
                ['outlet_id', $req->outlet_id],
                ['is_bundle', 0],
                ['is_retail', 0]
            ])->whereDoesntHave('productXProductMaterial', function (Builder $query) use ($req) {
                $query->where([
                    ['product_id', $req->id],
                ]);
            })->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->inventory->unit_price, 0, '.', '.');
                })
                ->addColumn('available_stock', function ($data) {
                    if (isset($data->inventory->quantity)) {
                        if (fmod($data->inventory->quantity, 1) !== 0.00) {
                            return number_format($data->inventory->quantity, 1) . ' ' . $data->uom->name;
                        } else {
                            return intval($data->inventory->quantity) . ' ' . $data->uom->name;
                        }
                    } else {
                        return '0 ' . $data->uom->name;
                    }
                })
                ->addColumn('quantity', function ($data) {
                    return $data->inventory->quantity ?? 0;
                })
                ->addColumn('action', function ($data) use ($req) {
                    $purpose = 'select';
                    $productId = $req->id;
                    isset($data->inventory->quantity) ? $quantity = $data->inventory->quantity : $quantity = 0;
                    return view('component.product_material_action_column', compact('data', 'purpose', 'productId', 'quantity'))->render();
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Product Material of Product
    public function getProductMaterial(Request $req, $id)
    {
        try {
            // Query Data
            $data = ProductXProductMaterial::where('product_id', $id)->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->productMaterial->inventory->unit_price, 0, null, '.');
                })
                ->editColumn('total_unit_price', function ($data) {
                    return 'Rp ' . number_format($data->total_unit_price, 0, null, '.');
                })
                ->addColumn('name', function ($data) {
                    return $data->productMaterial->name;
                })
                ->addColumn('display_quantity', function ($data) {
                    return round($data->quantity) . ' ' . $data->productMaterial->uom->name;
                })
                ->addColumn('available_stock', function ($data) {
                    if (fmod($data->productMaterial->inventory->quantity, 1) !== 0.00) {
                        return number_format($data->productMaterial->inventory->quantity, 1) . ' ' . $data->productMaterial->uom->name;
                    } else {
                        return intval($data->productMaterial->inventory->quantity) . ' ' . $data->productMaterial->uom->name;
                    }
                })
                ->addColumn('description', function ($data) {
                    return $data->productMaterial->description;
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Start Price Of Product
    public function getProductStartPrice(Request $req, $product_id)
    {
        try {
            // Sum Data
            $data = ProductXProductMaterial::where([
                ['product_id', $product_id],
                ['outlet_id', $req->outlet_id]
            ])->sum('total_unit_price');
            // Return Response JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Product Material to `product_x_product_material` Table
    public function storeProductMaterial(Request $req)
    {
        try {
            // Get Product Material UnitPrice
            $unitPrice = Inventory::where('product_material_id', $req->product_material_id)->first()->unit_price;
            // Store Data
            $data = new ProductXProductMaterial;
            $data->outlet_id = $req->outlet_id;
            $data->product_id = $req->product_id;
            $data->quantity = $req->quantity;
            $data->total_unit_price = ($unitPrice * $req->quantity);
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

    // Change Product Material Quantity for Product
    public function changeProductMaterialQuantity(Request $req)
    {
        try {
            // Change Stock Data
            $data = ProductXProductMaterial::where([
                ['product_id', $req->product_id],
                ['product_material_id', $req->product_material_id]
            ])->first();
            $data->quantity = $req->quantity;
            $data->total_unit_price = ($req->quantity * $data->productMaterial->inventory->unit_price);
            $data->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Jumlah!'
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

    //
    public function getCode(Request $req)
    {
        try {
            // Sum Data
            $data = Product::where([
                ['code', $req->code],
                ['outlet_id', $req->destination_outlet]
            ])->first();
            // Return Response JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
