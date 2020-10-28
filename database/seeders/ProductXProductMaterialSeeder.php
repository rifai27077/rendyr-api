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
        $db->outlet_id = 1;
        $db->product_id = 1;
        $db->is_default = 1;
        $db->product_material_id = 1;
        $db->quantity = 10;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 1;
        $db->product_id = 2;
        $db->is_default = 1;
        $db->product_material_id = 2;
        $db->quantity = 10;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 1;
        $db->product_id = 3;
        $db->is_default = 1;
        $db->product_material_id = 3;
        $db->quantity = 10;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 1;
        $db->product_id = 3;
        $db->product_material_id = 4;
        $db->quantity = 10;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 1;
        $db->product_id = 4;
        $db->is_default = 1;
        $db->product_material_id = 5;
        $db->quantity = 10;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 1;
        $db->product_id = 5;
        $db->is_default = 1;
        $db->product_material_id = 6;
        $db->quantity = 10;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 1;
        $db->product_id = 6;
        $db->is_default = 1;
        $db->product_material_id = 7;
        $db->quantity = 10;
        $db->save();

        $db = new ProductXProductMaterial;
        $db->outlet_id = 1;
        $db->product_id = 7;
        $db->is_default = 1;
        $db->product_material_id = 8;
        $db->quantity = 10;
        $db->save();

    }
}
