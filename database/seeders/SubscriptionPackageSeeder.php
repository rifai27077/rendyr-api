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
        $db->name = 'Paket 3 Bulan';
        $db->price = 80000;
        $db->price_before = 250000;
        $db->duration = 3;
        $db->days = 90;
        $db->description = 'Dibayar Rp240.000 untuk 3 bulan';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 12 Bulan';
        $db->price = 60000;
        $db->price_before = 1000000;
        $db->duration = 12;
        $db->days = 360;
        $db->description = 'Dibayar Rp720.000 untuk 12 bulan';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 6 Bulan';
        $db->price = 70000;
        $db->price_before = 2500000;
        $db->duration = 6;
        $db->days = 180;
        $db->description = 'Dibayar Rp420.000 untuk 6 bulan';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun + Hardware';
        $db->price = 2300000;
        $db->price_before = 0;
        $db->duration = 14;
        $db->days = 420;
        $db->feature = 'Hardware: Tablet Advan 8", Printer Kasir, Tablet Standing';
        $db->description = 'Paket 1 Tahun + Hardware';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun + Hardware';
        $db->price = 2500000;
        $db->price_before = 0;
        $db->duration = 14;
        $db->days = 420;
        $db->feature = 'Hardware: Tablet Advan 8", Printer Kasir, Tablet Standing, Cash Drawer';
        $db->description = 'Paket 1 Tahun + Hardware';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 2 Tahun + Hardware';
        $db->price = 3000000;
        $db->price_before = 0;
        $db->duration = 26;
        $db->days = 780;
        $db->feature = 'Hardware: Tablet Advan 8", Printer Kasir, Tablet Standing, Cash Drawer';
        $db->description = 'Paket 2 Tahun + Hardware';
        $db->save();

    }
}
