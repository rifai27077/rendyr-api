<?php

namespace Database\Seeders;

use App\Models\ProductVariance;
use Illuminate\Database\Seeder;

class ProductVarianceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProductVariance::truncate();

        $db = new ProductVariance;
        // $db->id = 1;
        $db->outlet_id = 2;
        $db->name = 'Regular';
        $db->description = 'reguler';
        $db->save();
        
        $db = new ProductVariance;
        // $db->id = 1;
        $db->outlet_id = 2;
        $db->name = 'Large';
        $db->description = 'large';
        $db->save();

    }
}
