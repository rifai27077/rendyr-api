<?php

namespace Database\Seeders;

use App\Models\Inventory;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Inventory::truncate();

        // Seed Table
        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_id = 1;
        $db->uom_id = 4;
        $db->product_material_id = 1;
        $db->quantity = 100;
        $db->unit_price = 7000;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_id = 2;
        $db->uom_id = 1;
        $db->product_material_id = 2;
        $db->quantity = 75;
        $db->unit_price = 1500;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->product_id = 3;
        $db->product_material_id = 3;
        $db->quantity = 28;
        $db->unit_price = 1000;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->product_id = 4;
        $db->product_material_id = 5;
        $db->quantity = 28;
        $db->unit_price = 9000;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->product_id = 5;
        $db->product_material_id = 6;
        $db->quantity = 28;
        $db->unit_price = 1000;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->product_id = 6;
        $db->product_material_id = 7;
        $db->quantity = 90;
        $db->unit_price = 500;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->product_id = 7;
        $db->product_material_id = 8;
        $db->quantity = 36;
        $db->unit_price = 1500;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->uom_id = 4;
        $db->product_id = 8;
        $db->product_material_id = 4;
        $db->quantity = 36;
        $db->unit_price = 2500;
        $db->save();
            
    }
}
