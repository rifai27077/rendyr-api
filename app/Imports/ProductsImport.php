<?php

namespace App\Imports;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductMaterial;
use App\Models\ProductXProductMaterial;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;

class ProductsImport implements ToModel, WithValidation, WithHeadingRow
{

    use Importable;

    private $outletId;

    public function __construct($outletId)
    {
        $this->outletId = $outletId;
    }

    public function model(array $row)
    {
        return DB::transaction(function () use ($row) {
            // create product category
            $category = new ProductCategory();
            $category->outlet_id = $this->outletId;
            $category->name = 'Import file ' . date('d-m-Y H:i');
            $category->description = 'ditambahkan menggunakan file CSV / XLSX';
            $category->save();
            // create product
            $product = new Product();
            $product->name = $row['nama'];
            $product->sales_price = $row['harga'];
            $product->product_category_id = $category->id;
            $product->outlet_id = $this->outletId;
            $product->image = 'default-product.svg';
            $product->code = '';
            $product->is_service = 0;
            $product->uom_id = 4;
            $product->uom_name = 'Pcs';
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
                $inventory->unit_price = $product->sales_price;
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
            'harga' => 'required'
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama.required' => 'kolom :attribute tidak ditemukan di dalam file',
            'harga.required' => 'kolom :attribute tidak ditemukan di dalam file',
        ];
    }

}
