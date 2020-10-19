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
        $db->amount = 0;
        $db->is_percent = 1;
        $db->description = 'Tidak Ada Promo';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->save();

        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 2;
        $db->name = 'Opening';
        $db->amount = 0.10;
        $db->is_percent = 1;
        $db->description = 'Promo awal buka';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->save();

        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 1;
        $db->name = 'End Year';
        $db->amount = 0.15;
        $db->is_percent = 1;
        $db->description = 'Promo akhir tahun';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->save();

    }
}
