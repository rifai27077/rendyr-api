<?php

namespace Database\Seeders;

use App\Models\Promo;
// use Illuminate\Support\Carbon;
use DateTime;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PromoSeeder extends Seeder
{

    public function run()
    {

        $faker = Faker::create('id_ID');

        // Truncate Table
        Promo::truncate();
        $dateTime = new DateTime('tomorrow');

        // Seed Table
        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 1;
        $db->name = 'Tidak Ada Promo';
        $db->amount = 0;
        $db->is_percent = 1;
        $db->description = 'Tidak Ada Promo';
        $db->start_date = date('Y-m-d H:i:s');
        $db->end_date = $dateTime->format('Y-m-d H:i:s');
        $db->save();

        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 2;
        $db->name = 'Opening';
        $db->amount = 0.10;
        $db->is_percent = 1;
        $db->description = 'Promo awal buka';
        $db->start_date = date('Y-m-d H:i:s');
        $db->end_date = $dateTime->format('Y-m-d H:i:s');
        $db->save();

        $db = new Promo;
        $db->outlet_id = 1;
        $db->promo_type_id = 1;
        $db->name = 'End Year';
        $db->amount = 10000;
        $db->is_percent = 0;
        $db->description = 'Promo akhir tahun';
        $db->start_date = date('Y-m-d H:i:s');
        $db->end_date = $dateTime->format('Y-m-d H:i:s');
        $db->save();

    }
}
