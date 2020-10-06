<?php

namespace Database\Seeders;

use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderDetailSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        OrderDetail::truncate();

        // Seed Table
        $db = new OrderDetail;
        $db->outlet_id = 1;
        $db->order_id = 1;
        $db->product_id = 1;
        $db->product_name = Product::whereId(1)->first()->name;
        $db->quantity = 4;
        $db->amount = 5000;
        $db->total_amount = 20000;
        $db->description = 'Order Detail 1';
        $db->save();

        $db = new OrderDetail;
        $db->outlet_id = 1;
        $db->order_id = 2;
        $db->product_id = 2;
        $db->product_name = Product::whereId(2)->first()->name;
        $db->quantity = 2;
        $db->amount = 10000;
        $db->total_amount = 20000;
        $db->description = 'Order Detail 2';
        $db->save();
            
    }
}
