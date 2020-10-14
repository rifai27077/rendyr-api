<?php

namespace Database\Seeders;

use App\Models\OrderDelivery;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Workstate;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class OrderDeliverySeeder extends Seeder
{

    public function run()
    {

        $faker = Faker::create('id_ID');

        // Truncate Table
        OrderDelivery::truncate();

        // Seed Table
        $db = new OrderDelivery;
        $db->outlet_id = 1;
        $db->order_id = 1;
        $db->agent_id = 1;
        $db->vehicle_id = 1;
        $db->workstate_id = 1;
        $db->agent_name = User::whereId(1)->first()->name;
        $db->vehicle_name = Vehicle::whereId(1)->first()->name;
        $db->workstate_name = Workstate::whereId(1)->first()->name;
        $db->delivery_date = $faker->dateTime;
        $db->description = 'Pengantaran Pesanan';
        $db->save();

        $db = new OrderDelivery;
        $db->outlet_id = 1;
        $db->order_id = 2;
        $db->agent_id = 2;
        $db->vehicle_id = 2;
        $db->workstate_id = 1;
        $db->agent_name = User::whereId(2)->first()->name;
        $db->vehicle_name = Vehicle::whereId(2)->first()->name;
        $db->workstate_name = Workstate::whereId(1)->first()->name;
        $db->delivery_date = $faker->dateTime;
        $db->description = 'Pengantaran Pesanan';
        $db->save();
            
    }
}
