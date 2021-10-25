<?php

namespace Database\Seeders;

use App\Models\CustomerType;
use Illuminate\Database\Seeder;

class CustomerTypeSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        CustomerType::truncate();

        // Seed Table
        $db = new CustomerType;
        $db->outlet_id = 2;
        $db->name = 'Pelanggan Biasa';
        $db->description = 'Biasa aja';
        $db->save();

        $db = new CustomerType;
        $db->outlet_id = 2;
        $db->name = 'Pelanggan Setia';
        $db->description = 'Setia banget';
        $db->save();

    }

}
