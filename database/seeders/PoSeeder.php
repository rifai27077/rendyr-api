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
        $data = new Po;
        $data->outlet_id = 1;
        $data->product_material_id = 1;
        $data->po_date = $faker->dateTime;
        $data->po_number = Str::random(8);
        $data->quantity = 2;
        $data->unit_price = 15000;
        $data->total_amount = 30000;
        $data->save();
        
    }

}
