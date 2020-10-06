<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PromoSeeder extends Seeder
{

    public function run()
    {

        $faker = Faker::create('id_ID');

        // Truncate Table
        Promo::truncate();

        // Seed Table
        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 1;
        $db->name = 'Tidak Ada Promo';
        $db->description = 'Tidak Ada Promo';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->save();

        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 2;
        $db->name = 'Promo 1';
        $db->description = 'Ini Promo 1';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->save();

        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 1;
        $db->name = 'Promo 2';
        $db->description = 'Ini Promo 2';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->save();

    }
}
