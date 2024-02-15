<?php

namespace App\Imports;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductMaterial;
use App\Models\ProductXProductMaterial;
use App\Models\Uom;
use App\Rules\ProductCode;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class ProductsImport implements ToModel, WithValidation, WithHeadingRow, SkipsEmptyRows, WithCalculatedFormulas
{

    use Importable;

    private $outletId;
    private $defaultFilePath;

    public function __construct($outletId, $defaultFilePath)
    {
        $this->outletId = $outletId;
        $this->defaultFilePath = $defaultFilePath;
    }

    private function checkRow($row)
    {
        $result = true;
        foreach ($row as $key => $value) {
            if (!$value) {
                $result = false;
                break;
            }
        }
        return $result;
    }

    public function model(array $row)
    {
        return DB::transaction(function () use ($row) {
            $categoryId = 0;
            $uomId = 4;
            $uomName = 'Pcs';
            // find similar category            
            $findCategory = ProductCategory::whereRaw('lower(trim(name)) like (?) AND outlet_id = (?)', ["%" . trim($row['kategori']) . "%", $this->outletId])->first();
            if ($findCategory) {
                $categoryId = $findCategory->id;
            } else {
                // create product category
                $category = new ProductCategory();
                $category->outlet_id = $this->outletId;
                $category->name = $row['kategori'];
                $category->description = '';
                $category->save();
                $categoryId = $category->id;
            }
            // find similar uom            
            $findUom = Uom::whereRaw('lower(trim(name)) like (?)', ["%" . trim($row['satuan']) . "%"])->first();
            if ($findUom) {
                $uomId = $findUom->id;
                $uomName = $findUom->name;
            }
            // create product
            $product = new Product();
            $product->name = $row['nama'];
            $sanitizedPrice = preg_replace('/[^0-9]/', '', $row['harga_jual']);
            if ($sanitizedPrice == '') $sanitizedPrice = 0;
            $product->sales_price = $sanitizedPrice;
            $product->outlet_id = $this->outletId;
            $product->product_category_id = $categoryId;
            $product->image = $this->defaultFilePath;
            if (array_key_exists('barcode', $row))
                $product->code = $row['barcode'] ? $row['barcode'] : '';
            $product->is_service = 0;
            $product->uom_id = $uomId;
            $product->uom_name = $uomName;
            $product->selling_type_id = 1;
            $product->is_sales = 1;
            $product->is_bundle = 0;
            $product->is_retail = 1;
            $product->maintain_stock = 0;
            $product->description = 'ditambahkan melalui import file';
            $product->save();
            if ($product->is_retail == 1) {
                // Insert ProductMaterial
                $material = new ProductMaterial();
                $material->outlet_id = $this->outletId;
                $material->uom_id = 4;
                $material->is_bundle = $product->is_bundle;
                $material->is_retail = $product->is_retail;
                $material->name = $product->name;
                $material->description = $product->description;
                $material->expired_date = $product->expired_date == "" ? null : $product->expired_date;
                $material->save();
                // Insert Inventory
                $inventory = new Inventory();
                $inventory->outlet_id = $this->outletId;
                $inventory->uom_id = 4;
                $inventory->product_material_id = $material->id;
                $inventory->unit_price = 0;
                if (array_key_exists('hpp', $row)) {
                    $sanitizedHpp = preg_replace('/[^0-9]/', '', $row['hpp']);
                    if ($sanitizedHpp == '') $sanitizedHpp = 0;
                    $inventory->unit_price = $sanitizedHpp;
                }
                $inventory->save();
                // Insert ProductXProductMaterial
                $productXProductMaterial = new ProductXProductMaterial();
                $productXProductMaterial->outlet_id = $this->outletId;
                $productXProductMaterial->product_id = $product->id;
                $productXProductMaterial->product_material_id = $material->id;
                $productXProductMaterial->quantity = 1;
                $productXProductMaterial->total_unit_price = ($inventory->unit_price * $productXProductMaterial->quantity);
                $productXProductMaterial->save();
            }
            return $product;
        });
    }

    public function rules(): array
    {
        return [
            'nama' => 'required',
            'harga_jual' => 'required',
            'barcode' => ['nullable', new ProductCode($this->outletId), 'distinct:strict'],
            'kategori' => 'required',
            'satuan' => 'required'
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'hpp.numeric' => 'Kolom :attribute harus berupa angka',
            'nama.required' => 'Kolom :attribute tidak ditemukan di dalam file',
            'harga_jual.required' => 'Kolom :attribute tidak ditemukan di dalam file',
            'kategori.required' => 'Kolom :attribute tidak ditemukan di dalam file',
            'satuan.required' => 'Kolom :attribute tidak ditemukan di dalam file',
        ];
    }
}
