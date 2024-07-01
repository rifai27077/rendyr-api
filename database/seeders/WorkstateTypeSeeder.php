<?php

namespace Database\Seeders;

use App\Models\WorkstateType;
use Illuminate\Database\Seeder;

class WorkstateTypeSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        WorkstateType::truncate();

        // Seed Table
        $db = new WorkstateType;
        $db->outlet_id = 2;
        $db->name = 'Order';
        $db->description = 'Transaksi';
        $db->save();

        $db = new WorkstateType;
        $db->outlet_id = 2;
        $db->name = 'Delivery';
        $db->description = 'Pengiriman';
        $db->save();

        $db = new WorkstateType;
        $db->outlet_id = 2;
        $db->name = 'Services';
        $db->description = 'Jasa';
        $db->save();

        $db = new WorkstateType;
        $db->outlet_id = 2;
        $db->name = 'Reservasi';
        $db->description = 'Reservasi';
        $db->save();

        $db = new WorkstateType;
        $db->outlet_id = 2;
        $db->name = 'Billing';
        $db->description = 'Billing';
        $db->save();

        $db = new WorkstateType;
        $db->outlet_id = 2;
        $db->name = 'Pick up';
        $db->description = 'Pick up order';
        $db->save();

    }

}
