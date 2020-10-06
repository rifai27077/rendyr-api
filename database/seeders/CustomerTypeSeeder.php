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
        $db->outlet_id = 1;
        $db->name = 'Berbayar';
        $db->description = 'Pengguna Berbayar Bulanan';
        $db->save();

        $db = new CustomerType;
        $db->outlet_id = 1;
        $db->name = 'Gratis';
        $db->description = 'Pengguna Gratis';
        $db->save();

        $db = new CustomerType;
        $db->outlet_id = 1;
        $db->name = 'Premium';
        $db->description = 'Pengguna Layanan Lebih';
        $db->save();
        
    }

}
