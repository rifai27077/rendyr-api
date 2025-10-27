<?php

namespace App\Helpers;

use App\Models\ProductMaterialUnit;
use App\Models\Inventory;

class UomConversionHelper
{
    /**
     * Update semua stok konversi berdasarkan stok dasar
     *
     * @param  int  $productMaterialId
     * @return void
     */
    public static function updateConvertedStock($productMaterialId)
    {
        // Ambil stok dasar dari inventory
        $inventory = Inventory::where('product_material_id', $productMaterialId)->first();

        \Log::info("Updating converted stock for product_material_id: $productMaterialId", ['inventory' => $inventory]);
        if (!$inventory) {
            return;
        }

        $baseStock = $inventory->quantity ?? 0;

        // Ambil semua unit konversi dari bahan ini
        $units = ProductMaterialUnit::where('product_material_id', $productMaterialId)->get();
        \Log::info("get units", ['units' => $units]);
        
        foreach ($units as $unit) {
            \Log::info("Update unit", ['unit' => $unit]);
            $converted = 0;

            if ($unit->conversion_value > 0) {
                if ($unit->is_smaller == 1) {
                    // contoh: 1 pack = 1000 gr → 1 gr = 1 / 1000 pack
                    $converted = $baseStock * $unit->conversion_value;
                } else {
                    // contoh: 1 karton = 12 pack → 1 pack = 1 / 12 karton
                    $converted = $baseStock / $unit->conversion_value;
                }
            }

             \Log::info("Update converted_stock", ['converted_stock' => $converted]);
            // Update field converted_stock di tabel product_material_units
            $unit->converted_stock = $converted;
            $unit->save();
        }
    }
}
