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
        $db->outlet_id = 1;
        $db->product_category_id = 2;
        $db->product_image_id = 1;
        $db->promo_id = 1;
        $db->selling_type_id = 2;
        $db->code = Str::random(8);
        $db->name = 'Gayung';
        $db->is_sales = 1;
        $db->sales_price = 10000;
        $db->description = 'Gayung Mandi';
        $db->save();

        $db = new Product;
        $db->outlet_id = 1;
        $db->product_category_id = 1;
        $db->product_image_id = 1;
        $db->promo_id = 2;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Top Coffee - Gula Aren';
        $db->is_sales = 1;
        $db->sales_price = 2000;
        $db->description = 'Kopi Sachet';
        $db->save();

        $db = new Product;
        $db->outlet_id = 1;
        $db->product_category_id = 1;
        $db->product_image_id = 1;
        $db->promo_id = 2;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Beng Beng';
        $db->is_sales = 1;
        $db->sales_price = 1500;
        $db->description = 'Snack Coklat';
        $db->save();

        $db = new Product;
        $db->outlet_id = 1;
        $db->product_category_id = 1;
        $db->product_image_id = 1;
        $db->promo_id = 3;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Chitato Besar';
        $db->is_sales = 1;
        $db->sales_price = 9500;
        $db->description = 'Makanan Ringan Keripik';
        $db->save();

        $db = new Product;
        $db->outlet_id = 1;
        $db->product_category_id = 1;
        $db->product_image_id = 1;
        $db->promo_id = 1;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Top';
        $db->is_sales = 1;
        $db->sales_price = 2000;
        $db->description = 'Snack Coklat';
        $db->save();

        $db = new Product;
        $db->outlet_id = 1;
        $db->product_category_id = 1;
        $db->product_image_id = 1;
        $db->promo_id = 1;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Chocolatos';
        $db->is_sales = 1;
        $db->sales_price = 1000;
        $db->description = 'Wafer Roll Coklat';
        $db->save();

        $db = new Product;
        $db->outlet_id = 1;
        $db->product_category_id = 1;
        $db->product_image_id = 1;
        $db->promo_id = 1;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Luwak - White Coffee';
        $db->is_sales = 1;
        $db->sales_price = 2000;
        $db->description = 'Kopi Sachet';
        $db->save();

        $db = new Product;
        $db->outlet_id = 1;
        $db->product_category_id = 1;
        $db->product_image_id = 1;
        $db->promo_id = 1;
        $db->selling_type_id = 1;
        $db->code = Str::random(8);
        $db->name = 'Martabak Biasa';
        $db->is_sales = 1;
        $db->sales_price = 13000;
        $db->description = 'Martabak Manis Biasa';
        $db->save();
            
    }
}
