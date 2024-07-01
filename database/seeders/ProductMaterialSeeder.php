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
        $db->uom_id = 2;
        $db->name = 'Air Mineral';
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Label';
        $db->save();
        
        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Tutup Botol';
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Telur';
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 1;
        $db->name = 'Tepung';
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Gayung';
        $db->save();

        $db = new ProductMaterial;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->name = 'Power Bank';
        $db->save();        

    }
}
