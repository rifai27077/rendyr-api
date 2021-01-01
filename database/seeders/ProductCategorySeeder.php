<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        ProductCategory::truncate();

        // Seed Table
        $db = new ProductCategory;
        $db->outlet_id = 2;
        $db->name = 'Makanan';
        $db->description = 'Makanan';
        $db->save();

        $db = new ProductCategory;
        $db->outlet_id = 2;
        $db->name = 'Parabot';
        $db->description = 'Parabot';
        $db->save();

        $db = new ProductCategory;
        $db->outlet_id = 2;
        $db->name = 'Minuman';
        $db->description = 'Minuman';
        $db->save();

        $db = new ProductCategory;
        $db->outlet_id = 2;
        $db->name = 'Sembako';
        $db->description = 'Sembako';
        $db->save();

        $db = new ProductCategory;
        $db->outlet_id = 2;
        $db->name = 'Cepat Saji';
        $db->description = 'Cepat Saji';
        $db->save();

    }
}
