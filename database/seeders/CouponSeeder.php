<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{

    public function run()
    {

        $faker = Faker::create('id_ID');

        // Truncate Table
        Coupon::truncate();

        // Seed Table
        $db = new Coupon;
        $db->outlet_id = 1;
        $db->name = 'Tanpa Kupon';
        $db->is_percent = 1;
        $db->description = 'Tanpa Kupon';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->amount = 0;
        $db->save();

        $db = new Coupon;
        $db->outlet_id = 1;
        $db->name = 'Belanja Terus';
        $db->is_percent = 1;
        $db->description = 'Belanja Tak Habis Habis';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->amount = 0.20;
        $db->save();

        $db = new Coupon;
        $db->outlet_id = 1;
        $db->name = 'Belanja Begadang';
        $db->is_percent = 1;
        $db->description = 'Belanja Malam';
        $db->start_date = $faker->dateTime;
        $db->end_date = $faker->dateTime;
        $db->amount = 0.30;
        $db->save();
            
    }
}
