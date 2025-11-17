<?php

namespace App\Http\Controllers;

use App\Helpers\UomConversionHelper;
use App\Http\Requests\ProductMaterialUnitRequest;
use App\Models\ProductMaterialUnit;
use App\Models\ProductXProductMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProductMaterialUnitController extends Controller
{
    // material unit datatable
    public function getMaterialUnitDataTable(Request $req)
    {
        $data = ProductMaterialUnit::query()->with('uom:id,name', 'productMaterial:id,name,uom_id', 'productMaterial.inventory');

        if ($req->has('product_material_id') && $req->product_material_id != '')
            $data = $data->where('product_material_id', $req->product_material_id);

        if (!$req->has('order'))
            $data = $data->orderBy('product_material_units.created_at', 'DESC');

        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('uom_name', function ($data) {
                return $data->uom ? $data->uom->name : '';
            })
            ->addColumn('product_material_uom', function ($data) {
                return $data->productMaterial->uom ?? null;
            })

            // Format conversion_value → hapus nol berlebih, tapi tetap ada desimal kalau perlu
            ->editColumn('conversion_value', function ($row) {
                // return rtrim(rtrim(number_format($row->conversion_value, 6, '.', '.'), '0'), ',');
                return $row->conversion_value;
            })

            // Format quantity (misal sisa stok)
            // ->editColumn('converted_stock', function ($row) {
            //     return rtrim(rtrim(number_format($row->converted_stock ?? 0, 3, ',', '.'), '0'), ',');
            // })

            // Format quantity (misal sisa stok)
            ->editColumn('converted_stock', function ($row) {
                $baseQty = optional(optional($row->productMaterial)->inventory)->quantity ?? 0;
                $conversion = $row->conversion_value ?? 1;

                // hitung stok hasil konversi
                if ($row->is_smaller) {
                    // jika satuan konversi lebih kecil dari satuan dasar → stok bertambah
                    $convertedQty = $baseQty * $conversion;
                } else {
                    // jika satuan konversi lebih besar dari satuan dasar → stok berkurang
                    $convertedQty = ($conversion != 0 ? $baseQty / $conversion : 0);
                }

                // format hasil konversi agar tampil rapi
                if (fmod($convertedQty, 1) == 0.00) {
                    $formatted = intval($convertedQty);
                } else {
                    $formatted = number_format($convertedQty, 3, '.', '.');
                }

                return $formatted;
            })


            // Format harga jadi Rupiah tapi tetap presisi
            ->editColumn('unit_price', function ($row) {
                return 'Rp ' . rtrim(rtrim(number_format($row->unit_price, 2, '.', '.'), '0'), ',');
            })

            // Tambahkan label lebih kecil / lebih besar biar jelas
            ->editColumn('is_smaller', function ($row) {
                return $row->is_smaller ? 'Lebih Kecil' : 'Lebih Besar';
            })

            ->make(true);
    }


    public function get($id)
    {
        $data = ProductMaterialUnit::with(['uom:id,name', 'productMaterial.inventory'])->find($id);
        if (!$data)
            return response()->make('', 204);

        // Ambil stok dasar dari inventory
        $baseQuantity = optional(optional($data->productMaterial)->inventory)->quantity ?? 0;

        // Hitung stok hasil konversi
        $conversion = $data->conversion_value ?? 1;
        $convertedStock = $data->is_smaller
            ? $baseQuantity * $conversion     // kalau lebih kecil → stok bertambah
            : ($conversion != 0 ? $baseQuantity / $conversion : 0); // kalau lebih besar → stok berkurang

        // Format tampilan stok dasar
        if (fmod($baseQuantity, 1) == 0.00) {
            $baseStockLabel = intval($baseQuantity);
        } else {
            $baseStockLabel = number_format($baseQuantity, 2, ',', '.');
        }

        // Format tampilan stok hasil konversi
        if (fmod($convertedStock, 1) == 0.00) {
            $convertedStockLabel = intval($convertedStock);
        } else {
            $convertedStockLabel = number_format($convertedStock, 3, ',', '.');
        }

        // Format tampilan lainnya
        $formatted = [
            'id' => $data->id,
            'outlet_id' => $data->outlet_id,
            'product_material_id' => $data->product_material_id,
            'uom_id' => $data->uom_id,
            'uom_name' => $data->uom ? $data->uom->name : '',
            'is_smaller' => $data->is_smaller,
            'is_smaller_label' => $data->is_smaller ? 'Lebih Kecil' : 'Lebih Besar',

            'unit_price' => $data->unit_price,
            'unit_price_label' => $data->unit_price,
            // 'unit_price_label' => rtrim(rtrim(number_format($data->unit_price, 2, '.', '.'), '0'), ','),

            'conversion_value' => $data->conversion_value,
            'conversion_value_label' => $data->conversion_value,
            // 'conversion_value_label' => rtrim(rtrim(number_format($data->conversion_value, 6, '.', '.'), '0'), ','),

            'base_stock' => $baseQuantity,
            'base_stock_label' => $baseStockLabel,

            'converted_stock' => $convertedStock,
            'converted_stock_label' => $convertedStockLabel,
        ];

        return response()->json($formatted);
    }

    public function fetch(Request $req)
    {
        $data = ProductMaterialUnit::with(['uom:id,name', 'productMaterial.inventory', 'productMaterial.uom'])->where('outlet_id', $req->outlet_id);

        if ($req->has('product_material_id') && $req->product_material_id != '')
            $data = $data->where('product_material_id', $req->product_material_id);

        $data = $data->get();

        return response()->json($data);
    }

    public function store(ProductMaterialUnitRequest $req)
    {
        $material = DB::transaction(function () use ($req) {
            // Query Insert Data
            $material = new ProductMaterialUnit();
            $material->outlet_id = $req->outlet_id;
            $material->uom_id = $req->uom_id;
            $material->product_material_id = $req->product_material_id;
            $material->is_smaller = $req->is_smaller;
            $material->conversion_value = $req->conversion_value;
            $material->unit_price = $req->unit_price;
            $material->converted_stock = $req->converted_stock;
            $material->save();

            UomConversionHelper::updateConvertedStock($req->product_material_id);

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
    public function update(ProductMaterialUnitRequest $req, $id)
    {
        $material = DB::transaction(function () use ($req, $id) {
            // Query Update Data
            $material = ProductMaterialUnit::find($id);
            if (!$material)
                return response()->make('', 204);
            $material->uom_id = $req->uom_id;
            $material->product_material_id = $req->product_material_id;
            $material->is_smaller = $req->is_smaller;
            $material->conversion_value = $req->conversion_value;
            $material->unit_price = $req->unit_price;
            $material->converted_stock = $req->converted_stock;
            $material->save();

            UomConversionHelper::updateConvertedStock($req->product_material_id);

            return $material;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $material->id
        ]);
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $productMaterialUnit = ProductMaterialUnit::find($id);
            if (!$productMaterialUnit)
                return response()->make('', 204);
            $productXProductMaterial = ProductXProductMaterial::where('product_material_id', $productMaterialUnit->product_material_id)->where('product_material_unit_id', $productMaterialUnit->id)->first();
            if ($productXProductMaterial) {
                return response()->json([
                    'title' => 'error',
                    'message' => 'Tidak dapat menghapus, karena satuan ini sudah digunakan oleh produk!',
                    'exception' => 'Cannot delete data, data already used by some product'
                ], 422);
            }
            // Delete ProductMaterial
            $productMaterialUnit->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        });
    }
}
