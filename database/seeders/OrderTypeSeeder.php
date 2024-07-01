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
        $db->order = 1;
        $db->is_kasair = 0;
        $db->icon = 'fas fa-chair';
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Bungkus';
        $db->order = 2;
        $db->is_kasair = 0;
        $db->icon = 'fas fa-shopping-bag';
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Pengiriman';
        $db->order = 3;
        $db->is_kasair = 1;
        $db->icon = 'fas fa-shipping-fast';
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Ojek Online';
        $db->order = 5;
        $db->icon = 'fas fa-biking';
        $db->is_kasair = 0;
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Jasa';
        $db->order = 6;
        $db->is_kasair = 1;
        $db->icon = 'fas fa-people-carry';
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Reservasi';
        $db->order = 7;
        $db->is_kasair = 0;
        $db->icon = 'fas fa-book';
        $db->description = '';
        $db->save();

        $db = new OrderType;
        $db->name = 'Penjemputan';
        $db->order = 4;
        $db->is_kasair = 1;
        $db->icon = 'fas fa-dolly-flatbed';
        $db->description = '';
        $db->save();

    }
}
