<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Customer::truncate();

        // Seed Table
        $db = new Customer;
        $db->outlet_id = 1;
        $db->customer_type_id = 1;
        // $db->code = 'Walk in Customer';
        $db->name = 'Walk in Customer';
        $db->description = 'Walk in Customer';
        $db->address = 'Walk in Customer';
        $db->phone = '000';
        $db->save();
        
        $db = new Customer;
        $db->outlet_id = 1;
        $db->customer_type_id = 1;
        // $db->code = '90XBA';
        $db->name = 'Andra';
        $db->description = 'Pengguna';
        $db->address = 'Tangerang';
        $db->phone = '023874892312';
        $db->save();

        $db = new Customer;
        $db->outlet_id = 1;
        $db->customer_type_id = 2;
        // $db->code = '90XBC';
        $db->name = 'Rizal';
        $db->description = 'Pengguna';
        $db->address = 'Bekasi';
        $db->phone = '023874892312';
        $db->save();

        $db = new Customer;
        $db->outlet_id = 1;
        $db->customer_type_id = 3;
        // $db->code = '90XBD';
        $db->name = 'Hana';
        $db->description = 'Pengguna';
        $db->address = 'Bogor';
        $db->phone = '023874892312';
        $db->save();

        $db = new Customer;
        $db->outlet_id = 1;
        $db->customer_type_id = 2;
        // $db->code = '90XJC';
        $db->name = 'Anton';
        $db->description = 'Pengguna';
        $db->address = 'Jakarta';
        $db->phone = '023874892312';
        $db->save();
            
    }
}
