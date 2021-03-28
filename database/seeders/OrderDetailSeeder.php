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
        // OrderDetail::truncate();

        // Seed Table
        $product = Product::whereId(1)->first();
        $db = new OrderDetail;
        $db->outlet_id = 2;
        $db->order_id = 1;
        $db->product_id = 1;
        $db->product_status_id = 1;
        $db->product_variance_id = 1;
        $db->product_variance_amount = 500000;
        $db->product_name = $product->name;
        $db->quantity = 3;
        $db->amount = $product->sales_price;
        $db->total_amount = ($product->sales_price * 3);
        $db->final_amount = ($db->total_amount - 0);
        $db->save();

        $product = Product::whereId(1)->first();
        $db = new OrderDetail;
        $db->outlet_id = 2;
        $db->order_id = 2;
        $db->product_id = 1;
        $db->product_status_id = 1;
        $db->product_variance_id = 2;
        $db->product_variance_amount = 500000;
        $db->product_name = $product->name;
        $db->quantity = 2;
        $db->amount = $product->sales_price;
        $db->total_amount = ($product->sales_price * 2);
        $db->final_amount = ($db->total_amount - 0);
        $db->save();

        $product = Product::whereId(2)->first();
        $db = new OrderDetail;
        $db->outlet_id = 2;
        $db->order_id = 3;
        $db->product_id = 2;
        $db->product_status_id = 2;
        $db->product_variance_id = 1;
        $db->product_variance_amount = 500000;
        $db->product_name = $product->name;
        $db->quantity = 2;
        $db->amount = $product->sales_price;
        $db->total_amount = ($product->sales_price * 2);
        $db->final_amount = ($db->total_amount - 0);
        $db->save();

    }
}
