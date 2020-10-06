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
        $data->name = 'Inventori 1';
        $data->description = 'Inventori';
        $data->quantity = 100;
        $data->unit_price = 90000;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->product_id = 2;
        $data->name = 'Inventori 2';
        $data->description = 'Inventori';
        $data->quantity = 75;
        $data->unit_price = 20000;
        $data->save();

        $data = new Inventory;
        $data->outlet_id = 1;
        $data->product_id = 3;
        $data->name = 'Inventori 3';
        $data->description = 'Inventori';
        $data->quantity = 28;
        $data->unit_price = 150000;
        $data->save();
            
    }
}
