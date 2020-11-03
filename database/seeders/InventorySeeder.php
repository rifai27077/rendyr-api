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
        $data = new Inventory;
        $data->outlet_id = 1;
        $data->product_id = 1;
        $data->uom_id = 4;
        $data->product_material_id = 1;
        $data->quantity = 100;
        $data->unit_price = 7000;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->product_id = 2;
        $data->uom_id = 1;
        $data->product_material_id = 2;
        $data->quantity = 75;
        $data->unit_price = 1500;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->uom_id = 4;
        $data->product_id = 3;
        $data->product_material_id = 3;
        $data->quantity = 28;
        $data->unit_price = 1000;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->uom_id = 4;
        $data->product_id = 4;
        $data->product_material_id = 5;
        $data->quantity = 28;
        $data->unit_price = 9000;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->uom_id = 4;
        $data->product_id = 5;
        $data->product_material_id = 6;
        $data->quantity = 28;
        $data->unit_price = 1000;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->uom_id = 4;
        $data->product_id = 6;
        $data->product_material_id = 7;
        $data->quantity = 90;
        $data->unit_price = 500;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->uom_id = 4;
        $data->product_id = 7;
        $data->product_material_id = 8;
        $data->quantity = 36;
        $data->unit_price = 1500;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->uom_id = 4;
        $data->product_id = 8;
        $data->product_material_id = 4;
        $data->quantity = 36;
        $data->unit_price = 2500;
        $data->save();
            
    }
}
