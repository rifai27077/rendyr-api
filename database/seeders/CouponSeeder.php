<?php

namespace Database\Seeders;

use App\Models\Coupon;
use DateTime;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{

    public function run()
    {

        $faker = Faker::create('id_ID');

        // Truncate Table
        Coupon::truncate();
        $dateTime = new DateTime('tomorrow');

        // Seed Table
        $db = new Coupon;
        $db->outlet_id = 2;
        $db->name = 'Tanpa Kupon';
        $db->is_percent = 1;
        $db->description = 'Tanpa Kupon';
        $db->start_date = date('Y-m-d H:i:s');
        $db->end_date = $dateTime->format('Y-m-d H:i:s');
        $db->amount = 0;
        $db->save();

        $db = new Coupon;
        $db->outlet_id = 2;
        $db->name = 'Belanja Terus';
        $db->is_percent = 0;    
        $db->description = 'Belanja Tak Habis Habis';
        $db->start_date = date('Y-m-d H:i:s');
        $db->end_date = $dateTime->format('Y-m-d H:i:s');
        $db->amount = 5000;
        $db->save();

        $db = new Coupon;
        $db->outlet_id = 2;
        $db->name = 'Belanja Begadang';
        $db->is_percent = 1;
        $db->description = 'Belanja Malam';
        $db->start_date = date('Y-m-d H:i:s');
        $db->end_date = $dateTime->format('Y-m-d H:i:s');
        $db->amount = 0.30;
        $db->max_amount = 7000;
        $db->save();
            
    }
}
