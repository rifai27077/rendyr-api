<?php

namespace Database\Seeders;

use App\Models\SubscriptionPackage;
use Illuminate\Database\Seeder;

class SubscriptionPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        SubscriptionPackage::truncate();
        
        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Bulan';
        $db->price = 75000;
        $db->duration = 30;
        $db->description = 'Paket 1 Bulan';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 2 Bulan';
        $db->price = 140000;
        $db->duration = 60;
        $db->description = 'Paket 2 Bulan';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun';
        $db->price = 400000;
        $db->duration = 365;
        $db->description = 'Paket 1 Tahun';
        $db->save();

    }
}
