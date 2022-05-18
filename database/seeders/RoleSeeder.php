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
        $db->name = 'Owner';
        $db->description = 'Owner Outlet';
        $db->save();

        $db = new Role;
        $db->name = 'Staf Kasir';
        $db->description = 'Staf Kasir';
        $db->save();

        $db = new Role;
        $db->name = 'Staf Umum';
        $db->description = 'Staf Umum';
        $db->save();

        $db = new Role;
        $db->name = 'Vendor';
        $db->description = 'Vendor';
        $db->save();

        $db = new Role;
        $db->name = 'Staf Produksi';
        $db->description = 'Staf Produksi';
        $db->save();

        $db = new Role;
        $db->name = 'Staf Admin';
        $db->description = 'Staf Admin';
        $db->save();

        $db = new Role;
        $db->name = 'Marketing Vendor';
        $db->description = 'Marketing Vendor';
        $db->save();

    }
}
