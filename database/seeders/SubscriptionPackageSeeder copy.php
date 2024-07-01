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
        $db->name = 'Paket 3 Bulan - 10 Outlet';
        $db->price = 1500000;
        $db->price_before = 2500000;
        $db->duration = 90;
        $db->description = 'Paket 3 Bulan - 10 Outlet';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 6 Bulan - 1 Outlet';
        $db->price = 400000;
        $db->price_before = 450000;
        $db->duration = 180;
        $db->description = 'Paket 6 Bulan - 1 Outlet';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 6 Bulan - 4 Outlet';
        $db->price = 800000;
        $db->price_before = 1800000;
        $db->duration = 180;
        $db->description = 'Paket 6 Bulan - 4 Outlet';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 6 Bulan - 10 Outlet';
        $db->price = 2500000;
        $db->price_before = 4500000;
        $db->duration = 180;
        $db->description = 'Paket 6 Bulan - 10 Outlet';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun - 1 Outlet';
        $db->price = 750000;
        $db->price_before = 900000;
        $db->duration = 365;
        $db->description = 'Paket 1 Tahun - 1 Outlet';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun - 4 Outlet';
        $db->price = 1500000;
        $db->price_before = 3600000;
        $db->duration = 365;
        $db->description = 'Paket 1 Tahun - 4 Outlet';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun - 10 Outlet';
        $db->price = 4000000;
        $db->price_before = 9000000;
        $db->duration = 365;
        $db->description = 'Paket 1 Tahun - 10 Outlet';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun + Hardware';
        $db->price = 1500000;
        $db->price_before = 0;
        $db->duration = 365;
        $db->feature = json_encode(['Tablet Holder/Stand', 'Printer Kasir']);
        $db->description = 'Paket 1 Tahun + Hardware';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun + Hardware';
        $db->price = 3500000;
        $db->price_before = 0;
        $db->duration = 365;
        $db->feature = json_encode(['Tablet Holder/Stand', 'Tablet Samsung Galaxy A8', 'Printer Kasir']);
        $db->description = 'Paket 1 Tahun + Hardware';
        $db->save();

        $db = new SubscriptionPackage;
        $db->name = 'Paket 1 Tahun + Hardware';
        $db->price = 3900000;
        $db->price_before = 0;
        $db->duration = 365;
        $db->feature = json_encode(['Tablet Holder/Stand', 'Tablet Samsung Galaxy A8', 'Printer Kasir', 'Cash Drawer']);
        $db->description = 'Paket 1 Tahun + Hardware';
        $db->save();

    }
}
