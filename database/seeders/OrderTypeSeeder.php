<?php

namespace Database\Seeders;

use App\Models\OrderType;
use Illuminate\Database\Seeder;

class OrderTypeSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        OrderType::truncate();

        // Seed Table
        $db = new OrderType;
        $db->name = 'Table';
        $db->is_kasair = 0;
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Bungkus';
        $db->is_kasair = 0;
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Delivery';
        $db->is_kasair = 1;
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Ojek Online';
        $db->is_kasair = 0;
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Jasa';
        $db->is_kasair = 1;
        $db->description = '';
        $db->save();

    }
}
