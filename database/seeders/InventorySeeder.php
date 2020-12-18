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
        $db->product_material_id = 1;
        $db->uom_id = 2;
        $db->quantity = 100;
        $db->unit_price = 2000;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_material_id = 2;
        $db->uom_id = 4;
        $db->quantity = 100;
        $db->unit_price = 1000;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_material_id = 3;
        $db->uom_id = 4;
        $db->quantity = 100;
        $db->unit_price = 1500;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_material_id = 4;
        $db->uom_id = 4;
        $db->quantity = 100;
        $db->unit_price = 5000;
        $db->save();
        
        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_material_id = 5;
        $db->uom_id = 1;
        $db->quantity = 100;
        $db->unit_price = 1500;
        $db->save();
            
        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_material_id = 6;
        $db->uom_id = 4;
        $db->quantity = 20;
        $db->unit_price = 15000;
        $db->save();

        $db = new Inventory;
        $db->outlet_id = 2;
        $db->product_material_id = 7;
        $db->uom_id = 4;
        $db->quantity = 30;
        $db->unit_price = 75000;
        $db->save();

    }
}
