<?php

namespace Database\Seeders;

use App\Models\SubscriptionPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SubscriptionPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate
        SubscriptionPackage::truncate();
        $json = File::get("database/data/subscription_packages.json");
        $data = json_decode($json);
        foreach ($data as $obj) {
            SubscriptionPackage::create(array(
                'uom_id' => $obj->uom_id,
                'name' => $obj->name,
                'price' => $obj->price,
                'price_before' => $obj->price_before,
                'duration' => $obj->duration,
                'days' => $obj->days,
                'feature' => $obj->feature,
                'description' => $obj->description,
                'is_bonus' => $obj->is_bonus,                
            ));
        }
    }
}
