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
        $i = 1;

        // Seed Table
        $db = new Customer;
        $db->outlet_id = 2;
        $db->customer_type_id = 1;
        $db->email = 'test' . $i++ . '@email.com';
        $db->name = 'Walk in Customer';
        $db->description = 'Walk in Customer';
        $db->address = '';
        $db->phone = '';
        $db->save();
        
        $db = new Customer;
        $db->outlet_id = 2;
        $db->customer_type_id = 1;
        $db->email = 'test' . $i++ . '@email.com';
        $db->name = 'Andra';
        $db->description = 'Pengguna';
        $db->address = 'Tangerang';
        $db->phone = '023874892312';
        $db->save();

        $db = new Customer;
        $db->outlet_id = 2;
        $db->customer_type_id = 2;
        $db->email = 'test' . $i++ . '@email.com';
        $db->name = 'Rizal';
        $db->description = 'Pengguna';
        $db->address = 'Bekasi';
        $db->phone = '023874892312';
        $db->save();

        $db = new Customer;
        $db->outlet_id = 2;
        $db->customer_type_id = 3;
        $db->email = 'test' . $i++ . '@email.com';
        $db->name = 'Hana';
        $db->description = 'Pengguna';
        $db->address = 'Bogor';
        $db->phone = '023874892312';
        $db->save();

        $db = new Customer;
        $db->outlet_id = 2;
        $db->customer_type_id = 2;
        $db->email = 'test' . $i++ . '@email.com';
        // $db->code = '90XJC';
        $db->name = 'Anton';
        $db->description = 'Pengguna';
        $db->address = 'Jakarta';
        $db->phone = '023874892312';
        $db->save();
            
    }
}
