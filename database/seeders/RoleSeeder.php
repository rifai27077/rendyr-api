<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Role::truncate();

        // Seed Table
        $db = new Role;
        $db->outlet_id = 1;
        $db->name = 'Owner';
        $db->description = 'Owner Outlet';
        $db->save();

        $db = new Role;
        $db->outlet_id = 1;
        $db->name = 'Kasir';
        $db->description = 'Cashier Outlet';
        $db->save();

        $db = new Role;
        $db->outlet_id = 1;
        $db->name = 'Pengantar';
        $db->description = 'Courier Outlet';
        $db->save();

        $db = new Role;
        $db->outlet_id = 1;
        $db->name = 'Support';
        $db->description = 'Support Vendor';
        $db->save();

        $db = new Role;
        $db->outlet_id = 1;
        $db->name = 'Admin Bisnis';
        $db->description = 'Admin Vendor';
        $db->save();


    }
}
