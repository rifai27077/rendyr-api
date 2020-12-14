<?php

namespace Database\Seeders;

use App\Models\ProductXProductMaterial;
use Illuminate\Database\Seeder;

class ProductXProductMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        ProductXProductMaterial::truncate();

        // Seed Table
        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 1;
        $db->product_material_id = 1;
        $db->quantity = 17;
        $db->total_unit_price = 34000;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 1;
        $db->product_material_id = 2;
        $db->quantity = 1;
        $db->total_unit_price = 1000;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 1;
        $db->product_material_id = 3;
        $db->quantity = 1;
        $db->total_unit_price = 1500;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 2;
        $db->product_material_id = 4;
        $db->quantity = 2;
        $db->total_unit_price = 10000;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 2;
        $db->product_material_id = 5;
        $db->quantity = 1;
        $db->total_unit_price = 4000;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 3;
        $db->product_material_id = 4;
        $db->quantity = 4;
        $db->total_unit_price = 20000;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 3;
        $db->product_material_id = 5;
        $db->quantity = 2;
        $db->total_unit_price = 8000;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 4;
        $db->product_material_id = 6;
        $db->quantity = 1;
        $db->total_unit_price = 15000;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 2;
        $db->product_id = 5;
        $db->product_material_id = 7;
        $db->quantity = 1;
        $db->total_unit_price = 95000;
        $db->save();
      
    }
}
