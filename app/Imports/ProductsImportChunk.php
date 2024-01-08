<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Uom;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImportChunk implements ToModel, WithBatchInserts, WithHeadingRow, WithCalculatedFormulas, SkipsEmptyRows
{
    use Importable;

    private $outletId;
    private $defaultFilePath;

    public function __construct($outletId, $defaultFilePath)
    {
        $this->outletId = $outletId;
        $this->defaultFilePath = $defaultFilePath;
    }

    public function batchSize(): int
    {
        return 500;
    }

    public function model(array $row)
    {
        $categoryId = 0;
        $uomId = 4;
        $uomName = 'Pcs';
        // find similar category
        $findCategory = ProductCategory::whereRaw('lower(name) like (?) AND outlet_id = (?)', ["%{$row['kategori']}%", $this->outletId])->first();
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
        $findUom = Uom::whereRaw('lower(name) like (?)', ["%{$row['kategori']}%"])->first();
        if ($findUom) {
            $uomId = $findUom->id;
            $uomName = $findUom->name;
        }
        return new Product([
            'name' => $row['nama'],
            'sales_price' => (int) preg_replace('/[^0-9]/', '', $row['harga_jual']) ?: 0,
            'outlet_id' => $this->outletId,
            'product_category_id' => $categoryId,
            'image' => $this->defaultFilePath,
            'code' => array_key_exists('barcode', $row) ? ($row['barcode'] ?: '') : '',
            'is_service' => 0,
            'uom_id' => $uomId,
            'uom_name' => $uomName,
            'selling_type_id' => 1,
            'is_sales' => 1,
            'is_bundle' => 0,
            'is_retail' => 1,
            'maintain_stock' => 0,
            'description' => 'ditambahkan melalui import file',
        ]);
    }
}
