<?php

namespace Database\Seeders;

use App\Models\OnlineReseller;
use Illuminate\Database\Seeder;

class OnlineResellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate table
        OnlineReseller::truncate();

        $db = new OnlineReseller;
        $db->name = 'Go Food';
        $db->image ='kasair/image/payment-method-logo/go-food.png';
        $db->save();

        $db = new OnlineReseller;
        $db->name = 'Grab Food';
        $db->image ='kasair/image/payment-method-logo/grab-food.png';
        $db->save();

        $db = new OnlineReseller;
        $db->name = 'Traveloka Eats';
        $db->image ='kasair/image/payment-method-logo/traveloka-eats.png';
        $db->save();

        $db = new OnlineReseller;
        $db->name = 'Shopee Food';
        $db->image ='kasair/image/payment-method-logo/shopee-food-logo.png';
        $db->save();
    }

}
