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
        $db->name = 'Pelanggan';
        $db->description = 'Customer yang sudah terdaftar dalam system';
        $db->save();

        $db = new CustomerType;
        $db->outlet_id = 2;
        $db->name = 'Non Pelanggan';
        $db->description = 'Customer yang belum terdaftar dalam system';
        $db->save();
        
    }

}
