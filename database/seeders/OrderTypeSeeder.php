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
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Bungkus';
        $db->description = '';
        $db->save();

    }
}
