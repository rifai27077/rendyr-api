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
        $db->name = 'Paket 90 Hari (3 Bulan)';
        $db->price = 2700;
        $db->price_before = 250000;
        $db->duration = 3;
        $db->days = 90;
        $db->description = 'Dibayar Rp243.000 untuk 90 hari';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 365 Hari (12 Bulan)';
        $db->price = 2000;
        $db->price_before = 1000000;
        $db->duration = 12;
        $db->days = 365;
        $db->description = 'Dibayar Rp730.000 untuk 365 hari';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 180 Hari (6 Bulan)';
        $db->price = 2500;
        $db->price_before = 2500000;
        $db->duration = 6;
        $db->days = 180;
        $db->description = 'Dibayar Rp450.000 untuk 6 bulan';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 365 Hari (12 Bulan) + Hardware';
        $db->price = 3500000;
        $db->price_before = 0;
        $db->duration = 14;
        $db->days = 420;
        $db->feature = 'Hardware: Tablet Samsung Galaxy Tab A7 Lite 8", Printer Kasir, Tablet Standing';
        $db->description = 'Paket 365 Hari + Hardware';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 365 Hari (12 Bulan) + Hardware';
        $db->price = 3700000;
        $db->price_before = 0;
        $db->duration = 14;
        $db->days = 420;
        $db->feature = 'Hardware: Tablet Samsung Galaxy Tab A7 Lite 8", Printer Kasir, Tablet Standing, Cash Drawer';
        $db->description = 'Paket 365 Hari + Hardware';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 730 Hari (24 Bulan) + Hardware';
        $db->price = 4200000;
        $db->price_before = 0;
        $db->duration = 26;
        $db->days = 780;
        $db->feature = 'Hardware: Tablet Samsung Galaxy Tab A7 Lite 8", Printer Kasir, Tablet Standing, Cash Drawer';
        $db->description = 'Paket 730 Hari + Hardware';
        $db->save();

        // Paket Bonus
        $db = new SubscriptionPackage;
        $db->name = 'Paket 90 Hari (3 Bulan)';
        $db->price = 0;
        $db->price_before = 0;
        $db->duration = 3;
        $db->days = 90;
        $db->description = 'Paket bonus untuk 90 hari';
        $db->is_bonus = 1;
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 365 Hari (12 Bulan)';
        $db->price = 0;
        $db->price_before = 0;
        $db->duration = 12;
        $db->days = 365;
        $db->description = 'Paket bonus untuk 365 hari';
        $db->is_bonus = 1;
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 180 Hari (6 Bulan)';
        $db->price = 0;
        $db->price_before = 0;
        $db->duration = 6;
        $db->days = 180;
        $db->description = 'Paket bonus untuk 180 hari';
        $db->is_bonus = 1;
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 365 Hari (12 Bulan) + Hardware';
        $db->price = 0;
        $db->price_before = 0;
        $db->duration = 14;
        $db->days = 420;
        $db->feature = 'Hardware: Tablet Samsung Galaxy Tab A7 Lite 8", Printer Kasir, Tablet Standing';
        $db->description = 'Paket bonus 365 Hari + Hardware';
        $db->is_bonus = 1;
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 365 Hari (12 Bulan) + Hardware';
        $db->price = 0;
        $db->price_before = 0;
        $db->duration = 14;
        $db->days = 420;
        $db->feature = 'Hardware: Tablet Samsung Galaxy Tab A7 Lite 8", Printer Kasir, Tablet Standing, Cash Drawer';
        $db->description = 'Paket Bonus + Hardware';
        $db->is_bonus = 1;
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 730 Hari (24 Bulan) + Hardware';
        $db->price = 0;
        $db->price_before = 0;
        $db->duration = 26;
        $db->days = 780;
        $db->feature = 'Hardware: Tablet Samsung Galaxy Tab A7 Lite 8", Printer Kasir, Tablet Standing, Cash Drawer';
        $db->description = 'Paket bonus 730 Hari + Hardware';
        $db->is_bonus = 1;
        $db->save();

    }
}
