<?php

namespace Database\Seeders;

use App\Models\ProductMaterial;
use Illuminate\Database\Seeder;

class ProductMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        ProductMaterial::truncate();

        // Seed Table
        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Telur';
        $db->sales_price = 2000;
        // $db->stock = 100;
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 1;
        $db->name = 'Terigu';
        $db->sales_price = 2000;
        // $db->stock = 90;
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Material 3';
        $db->sales_price = 2000;
        // $db->stock = 20;
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Material 4';
        $db->sales_price = 2000;
        // $db->stock = 20;
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Material 5';
        $db->sales_price = 2000;
        // $db->stock = 20;
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Material 6';
        $db->sales_price = 2000;
        // $db->stock = 20;
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Material 7';
        $db->sales_price = 2000;
        // $db->stock = 20;
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Material 8';
        $db->sales_price = 2000;
        // $db->stock = 20;
        $db->save();

    }
}
