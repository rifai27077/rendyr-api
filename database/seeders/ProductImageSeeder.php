<?php

namespace Database\Seeders;

use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        ProductImage::truncate();

        // Seed Table
        ProductImage::create([
          'outlet_id' => 1,
          'name' => 'dummy-img.png',
          'description' => 'Default Product Image'
        ]);
        
    }

}
