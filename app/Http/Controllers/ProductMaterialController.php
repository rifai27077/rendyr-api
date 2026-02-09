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
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class ProductMaterialController extends Controller
{

    // datatable
    public function getRecipeDataTable(Request $req)
    {
        $data = ProductMaterial::has('inventory')
            ->with(
                'inventory:product_material_id,unit_price,quantity',
                'uom:id,name',
                'productMaterialUnits:id,product_material_id,uom_id,converted_stock',
                'productMaterialUnits.uom:id,name'
            )
            ->select('product_materials.*')
            ->where([
                ['product_materials.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['product_materials.is_retail', 0],
                ['product_materials.is_bundle', 0],
            ]);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data = $data->whereDate('product_materials.created_at', '>=', $req->startDate)
                ->whereDate('product_materials.created_at', '<=', $req->endDate);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('product_materials.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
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
            ->addColumn('is_expired', function ($data) {
                if ($data->expired_date != null) {
                    date('Y-m-d', strtotime($data->expired_date)) <= date('Y-m-d') ? $isExpired = true : $isExpired = false;
                    return $isExpired;
                } else {
                    return false;
                }
            })
            ->addColumn('product_material_unit', function ($data) {
                return $data->productMaterialUnits;
            })
            ->make(true);
    }

    public function getRecipeCapital($outletId)
    {
        $data = Inventory::selectRaw('ROUND(SUM(unit_price * quantity), 2) AS total_value')
            ->where('outlet_id', $outletId)
            ->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->first();
        return response()->json($data);
    }

    public function getMaterialCapital($outletId)
    {
        $data = Inventory::selectRaw('ROUND(SUM(unit_price * quantity), 2) AS total_value')
            ->where('outlet_id', $outletId)
            ->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->first();
        return response()->json($data);
    }

    // material datatable
    public function getMaterialDataTable(Request $req)
    {
        // $data = ProductMaterial::has('inventory')
        //     ->has('productThroughProductXProductMaterialManageStock')
        //     ->with(
        //         'inventory:product_material_id,unit_price,quantity',
        //         'uom:id,name',
        //     )
        //     ->select('product_materials.*')
        //     ->where([
        //         ['product_materials.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        //         ['product_materials.is_bundle', 0],
        //         ['product_materials.is_retail', 1]
        //     ]);

        // if ($req->has('resource') && $req->resource == 'index-product-stock') {

        //     $data = $data->orWhere(function (Builder $query) use ($req) {
        //         $query->where('product_materials.is_retail', 1)->where('product_materials.is_automatic_stock', 0)->where('outlet_id', $req->outlet_id);
        //     });
        // }

        // $data = ProductMaterial::where(function ($q) use ($req) {
        //     $q->whereHas('inventory')
        //         ->whereHas('productThroughProductXProductMaterialManageStock')
        //         ->where([
        //             ['product_materials.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        //             ['product_materials.is_bundle', 0],
        //             ['product_materials.is_retail', 1],
        //         ]);

        //     // jika request resource = index-product-stock, tampilkan juga yang tidak punya relasi
        //     if ($req->has('resource') && $req->resource == 'index-product-stock') {
        //         $q->orWhereHas('inventory', function ($query) use ($req) {
        //             $query->where('deleted_at', null);
        //         })->where(function ($sub) use ($req) {
        //             $sub->whereDoesntHave('productThroughProductXProductMaterialManageStock')
        //                 ->where('product_materials.is_retail', 1)
        //                 ->where('product_materials.is_automatic_stock', 0)
        //                 ->where('outlet_id', $req->outlet_id);
        //         });
        //     }
        // })
        //     ->with(
        //         'inventory:product_material_id,unit_price,quantity',
        //         'uom:id,name'
        //     )
        //     ->select('product_materials.*');

        $data = ProductMaterial::where(function ($q) use ($req) {

            // KONDISI ATAS
            $q->where(function ($sub) use ($req) {

                $sub->whereHas('inventory')
                    ->whereHas('productThroughProductXProductMaterialManageStock')
                    ->where('product_materials.outlet_id', $req->outlet_id)
                    ->where('product_materials.is_bundle', 0)
                    ->where('product_materials.is_retail', 1);
            });

            // KONDISI BAWAH
            if ($req->resource == 'index-product-stock') {

                $q->orWhere(function ($sub) use ($req) {

                    $sub->whereHas('inventory', function ($q) {
                        $q->whereNull('deleted_at');
                    })
                        ->whereDoesntHave('productThroughProductXProductMaterialManageStock')
                        ->where('product_materials.outlet_id', $req->outlet_id)
                        ->where('product_materials.is_retail', 1)
                        ->where('product_materials.is_automatic_stock', 0);
                });
            }
        })
            ->with([
                'inventory:product_material_id,unit_price,quantity',
                'uom:id,name'
            ])
            ->select('product_materials.*');



        // $data = ProductMaterial::has('inventory')
        //     ->has('productThroughProductXProductMaterialManageStock')
        //     ->with([
        //         'inventory:product_material_id,unit_price,quantity',
        //         'uom:id,name',
        //     ])
        //     ->select('product_materials.*')
        //     ->where(function (Builder $query) use ($req) {
        //         $outletId = $req->has('outlet_id') ? $req->outlet_id : 0;

        //         $query->where([
        //             ['product_materials.outlet_id', $outletId],
        //             ['product_materials.is_bundle', 0],
        //             ['product_materials.is_retail', 1],
        //         ])
        //             ->orWhereHas('productRecipeWithStockThroughProductXProductMaterialManageStock', function (Builder $sub) use ($outletId) {
        //                 $sub->where([
        //                     ['products.outlet_id', $outletId],
        //                     ['products.is_retail', 0],
        //                     ['products.is_automatic_stock', 1],
        //                 ]);
        //             });
        //     });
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
                return optional(optional($data->productXProductMaterial)->product)->code;
            })
            ->addColumn('product_id', function ($data) {
                return optional(optional($data->productXProductMaterial)->product)->id;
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

    // get
    public function get(Request $req, $id)
    {
        $data = ProductMaterial::with('uom:id,name', 'inventory:product_material_id,unit_price,quantity')->find($id);
        if (!$data)
            return response()->make('', 204);
        $data->is_retail = $data->productXProductMaterial->product->is_retail ?? 0;
        $data->image = $data->productXProductMaterial->product->image ?? 'default-product.svg';
        $data->inventory->quantity = fmod($data->inventory->quantity, 1) == 0.00 ? intval($data->inventory->quantity) : $data->inventory->quantity;
        // response
        return response()->json($data);
    }

    // get name, image, uom
    public function getPrimaryAttr(Request $req, $id)
    {
        $data = ProductMaterial::with('uom:id,name')->find($id);
        if (!$data)
            return response()->make('', 204);
        $data->image = $data->productXProductMaterial->product->image ?? 'default-product.svg';
        // response
        return response()->json($data);
    }

    // store
    public function store(ProductMaterialRequest $req)
    {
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
            $material->description = $req->has('description') ? $req->description : '';
            $material->save();
            // Query Insert Inventory
            $inventory = new Inventory;
            $inventory->outlet_id = $req->outlet_id;
            $inventory->uom_id = $req->uom_id;
            $inventory->product_material_id = $material->id;
            $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
            $inventory->save();


            // insert multiple uom
            // if ($req->has('product_material_units')) {
            //     $product_material_units = json_decode($req->product_material_units);
            //     $data_product_material_units = [];
            //     foreach ($product_material_units as $key => $value) {
            //         $data_product_material_units[] = [
            //             'outlet_id' => $req->outlet_id,
            //             'product_material_id' => $material->id,
            //             'uom_id' => $value->uom_id,
            //             'is_smaller' => $value->is_smaller,
            //             'conversion_value' => $value->conversion_value,
            //             'unit_price' => $value->unit_price,
            //             'converted_stock' => $value->converted_stock,
            //         ];
            //     }
            //     ProductMaterialUnit::insert($data_product_material_units);
            // }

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
        // Query Update Data
        $material = ProductMaterial::find($id);
        if (!$material)
            return response()->make('', 204);


        $uomConvertionUsed = ProductMaterialUnit::where('product_material_id', $id)->where('uom_id', $req->uom_id)->first();
        if ($uomConvertionUsed) {
            return response()->json([
                'title' => 'error',
                'message' => 'Satuan ini tidak dapat digunakan sebagai satuan utama karena sudah digunakan sebagai satuan konversi!',
                'exception' => 'Primary UOM cannot be changed because it is already used in UOM conversion'
            ], 422);
        }

        $material = DB::transaction(function () use ($req, $id, $material) {
            $material->name = $req->name;
            $material->uom_id = $req->uom_id;
            $material->min_stock = $req->min_stock;
            if ($req->expired_date == '') {
                $material->expired_date = null;
            } else {
                $material->expired_date = $req->expired_date;
            }
            $material->description = $req->has('description') ? $req->description : '';
            $material->save();
            // Update Inventory Table
            $inventory = Inventory::where('product_material_id', $id)->first();
            $inventory->uom_id = $req->uom_id;
            $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
            $inventory->save();

            // update multiple uom
            // if ($req->has('product_material_units')) {
            //     $product_material_units = json_decode($req->product_material_units);
            //     $data_product_material_units = [];
            //     foreach ($product_material_units as $key => $value) {
            //         $data_product_material_units[] = [
            //             'outlet_id' => $req->outlet_id,
            //             'product_material_id' => $material->id,
            //             'uom_id' => $value->uom_id,
            //             'is_smaller' => $value->is_smaller,
            //             'conversion_value' => $value->conversion_value,
            //             'unit_price' => $value->unit_price,
            //             'converted_stock' => $value->converted_stock,
            //         ];
            //     }
            //     ProductMaterialUnit::where('product_material_id', $material->id)->delete();
            //     ProductMaterialUnit::insert($data_product_material_units);
            // }

            return $material;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $material->id ?? 0
        ]);
    }

    // delete
    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $productMaterial = ProductMaterial::find($id);
            if (!$productMaterial)
                return response()->make('', 204);
            $productXProductMaterial = ProductXProductMaterial::where('product_material_id', $id)->first();
            if ($productXProductMaterial) {
                return response()->json([
                    'title' => 'error',
                    'message' => 'Tidak dapat menghapus, karena bahan baku sudah digunakan oleh produk!',
                    'exception' => 'Cannot delete data, data already used by some product'
                ], 422);
            }
            // Delete ProductMaterial
            $productMaterial->delete();
            // Delete Inventory
            $inventory = Inventory::where('product_material_id', $id)->first();
            if ($inventory) $inventory->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        });
    }

    // fetch id & name only
    public function fetchName(Request $req)
    {
        $data = ProductMaterial::has('inventory')
            ->select('id', 'name')
            ->where([
                ['product_materials.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['product_materials.is_retail', 0],
                ['product_materials.is_bundle', 0],
            ])
            ->get();
        return response()->json($data);
    }

    function fetchProduct(Request $req)
    {
        $data = ProductMaterial::where(function ($q) use ($req) {
            $q->whereHas('inventory')
                ->whereHas('productThroughProductXProductMaterialManageStock')
                ->where([
                    ['product_materials.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                    ['product_materials.is_bundle', 0],
                    ['product_materials.is_retail', 1],
                ]);


            $q->orWhere(function ($sub) use ($req) {
                $sub->whereDoesntHave('productThroughProductXProductMaterialManageStock')
                    ->where('product_materials.is_retail', 1)
                    ->where('product_materials.is_automatic_stock', 0)
                    ->where('outlet_id', $req->outlet_id);
            });
        })
            ->select('product_materials.id', 'product_materials.name')->get();

        return response()->json($data);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = ProductMaterial::has('inventory')
            ->with('uom', 'inventory')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->get();
        // response
        return response()->json($data);
    }

    // get datatable of data not used yet by product id
    public function getDataTableUnusedByProductId(Request $req, $productId)
    {
        $data = ProductMaterial::with('inventory:product_material_id,unit_price,quantity')
            ->where([
                ['product_materials.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['product_materials.is_bundle', 0],
                ['product_materials.is_retail', 0]
            ])->whereDoesntHave('productXProductMaterial', function (Builder $query) use ($req, $productId) {
                $query->where('product_id', $productId);
            });
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('unit_price', function ($data) {
                return 'Rp ' . number_format($data->inventory->unit_price, 0, '.', '.');
            })
            ->addColumn('available_stock', function ($data) {
                if (isset($data->inventory->quantity)) {
                    if (fmod($data->inventory->quantity, 1) !== 0.00) {
                        return number_format($data->inventory->quantity, 2) . ' ' . $data->uom->name;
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
            ->addColumn('uom_name', function ($data) {
                return $data->uom->name ?? '';
            })
            ->make(true);
    }

    // datatable get by product id
    public function getDataTableByProductId(Request $req, $productId)
    {
        $data = ProductXProductMaterial::where('product_x_product_material.product_id', $productId)
            ->with('productMaterial:id,name,uom_id', 'inventory:product_material_id,unit_price,quantity', 'productMaterialUnit:id,product_material_id,uom_id,unit_price,converted_stock')
            ->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            });
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('product_x_product_material.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('unit_price', function ($data) {
                if ($data->product_material_unit_id == null) {
                    return 'Rp ' . number_format($data->productMaterial->inventory->unit_price, 0, null, '.');
                } else {
                    return 'Rp ' . rtrim(rtrim(number_format($data->productMaterialUnit->unit_price, 2, ',', '.'), '0'), ',');
                }
            })
            ->editColumn('total_unit_price', function ($data) {
                return 'Rp ' . rtrim(rtrim(number_format($data->total_unit_price, 2, '.', ''), '0'), '.');
            })
            ->editColumn('quantity', function ($data) {
                return rtrim(rtrim(number_format($data->quantity, 2, '.', ''), '0'), '.');
            })
            ->addColumn('remaining_stock', function ($data) {
                if ($data->product_material_unit_id == null) {
                    // return  number_format($data->productMaterial->inventory->quantity ?? 0, null, ',', '.');
                    return $data->productMaterial->inventory->quantity ?? 0;
                } else {
                    // return number_format($data->productMaterialUnit->converted_stock ?? 0, null, ',', '.');
                    return $data->productMaterialUnit->converted_stock ?? 0;
                }
            })
            ->addColumn('uom_id', function ($data) {
                if ($data->product_material_unit_id == null) {
                    return $data->productMaterial->uom_id ?? 0;
                } else {
                    return $data->productMaterialUnit->uom_id ?? 0;
                }
            })
            ->addColumn('uom_name', function ($data) {
                if ($data->product_material_unit_id == null) {
                    return $data->productMaterial->uom->name ?? "";
                } else {
                    return $data->productMaterialUnit->uom->name ?? "";
                }
            })
            ->make(true);
    }

    // get & check product code with product in the other outlet
    public function getCode(Request $req)
    {
        $data = Product::select('id', 'outlet_id', 'code')->where([
            ['code', $req->has('code') ? $req->code : ''],
            ['outlet_id', $req->has('destination_outlet') ? $req->destination_outlet : 0]
        ])->first();
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }
}
