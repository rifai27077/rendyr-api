<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Product::truncate();

        // Seed Table
        $db = new Product;
        $db->outlet_id = 2;
        $db->product_category_id = 1;
        $db->image = 'default-product.svg';
        $db->promo_id = 1;
        $db->is_bundle = 0;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Air Galon';
        $db->is_sales = 1;
        $db->sales_price = 48500;
        $db->description = 'Air Galon';
        $db->save();

        $db = new Product;
        $db->outlet_id = 2;
        $db->product_category_id = 1;
        $db->image = 'default-product.svg';
        $db->promo_id = 1;
        $db->is_bundle = 0;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Martabak Telor Biasa';
        $db->is_sales = 1;
        $db->sales_price = 24000;
        $db->description = 'Martabak Telor Biasa';
        $db->save();

        $db = new Product;
        $db->outlet_id = 2;
        $db->product_category_id = 1;
        $db->image = 'default-product.svg';
        $db->promo_id = 2;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Martabak Telor Spesial';
        $db->is_sales = 1;
        $db->sales_price = 38000;
        $db->description = 'Martabak Telor Spesial';
        $db->save();

        $db = new Product;
        $db->outlet_id = 2;
        $db->product_category_id = 2;
        $db->image = 'default-product.svg';
        $db->promo_id = 1;
        $db->is_bundle = 0;
        $db->selling_type_id = 2;
        $db->code = Str::random(8);
        $db->name = 'Gayung';
        $db->is_sales = 1;
        $db->is_retail = 1;
        $db->sales_price = 25000;
        $db->description = 'Gayung';
        $db->save();

        $db = new Product;
        $db->outlet_id = 2;
        $db->product_category_id = 2;
        $db->image = 'default-product.svg';
        $db->promo_id = 1;
        $db->is_bundle = 0;
        $db->selling_type_id = 2;
        $db->code = Str::random(8);
        $db->name = 'Power Bank';
        $db->is_sales = 1;
        $db->is_retail = 1;
        $db->sales_price = 95000;
        $db->description = 'Power Bank';
        $db->save();

    }
}
