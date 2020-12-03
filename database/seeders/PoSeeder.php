<?php

namespace Database\Seeders;

use App\Models\Po;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PoSeeder extends Seeder
{

    public function run()
    {

        $faker = Faker::create('id_ID');

        // Truncate Table
        Po::truncate();

        // Seed Table
        $db = new Po;
        $db->outlet_id = 2;
        $db->product_material_id = 1;
        $db->po_date = $faker->dateTime;
        $db->po_number = Str::random(8);
        $db->quantity = 2;
        $db->unit_price = 15000;
        $db->total_amount = 30000;
        $db->save();
        
    }

}
