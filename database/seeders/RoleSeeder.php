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
        $db->name = 'Petugas Antar';
        $db->description = 'CRUD';
        $db->save();

        $db = new Role;
        $db->outlet_id = 1;
        $db->name = 'Kasir';
        $db->description = 'CRUD';
        $db->save();

    }
}
