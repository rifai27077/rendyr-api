<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\Outlet;
use App\Models\SubscriptionPackage;
use App\Models\Workstate;
use Illuminate\Database\Seeder;

class BillingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        Billing::truncate();
        
        $outlet = Outlet::whereId(2)->first();
        $subscription = SubscriptionPackage::whereId(1)->first();
        $workstate = Workstate::whereId(12)->first();
        $db = new Billing;
        $db->company_id = 2;
        $db->outlet_id = $outlet->id;
        $db->subscription_package_id = $subscription->id;
        $db->workstate_id = $workstate->id;
        $db->outlet_name = $outlet->name;
        $db->subscription_package_name = $subscription->name;
        $db->subscription_package_duration = $subscription->duration;
        $db->subscription_package_price = $subscription->price;
        $db->workstate_name = $workstate->name;
        $db->save();

        $outlet = Outlet::whereId(3)->first();
        $subscription = SubscriptionPackage::whereId(2)->first();
        $workstate = Workstate::whereId(12)->first();
        $db = new Billing;
        $db->company_id = 3;
        $db->outlet_id = $outlet->id;
        $db->subscription_package_id = $subscription->id;
        $db->workstate_id = $workstate->id;
        $db->outlet_name = $outlet->name;
        $db->subscription_package_name = $subscription->name;
        $db->subscription_package_duration = $subscription->duration;
        $db->subscription_package_price = $subscription->price;
        $db->workstate_name = $workstate->name;
        $db->save();

    }
}
