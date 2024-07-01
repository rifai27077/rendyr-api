<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Permission::truncate();

        // Seed Table
        $db = new Permission;
        $db->outlet_id = 2;
        $db->name = 'All Operation';
        $db->description = 'All Operation';
        $db->save();

        $db = new Permission;
        $db->outlet_id = 2;
        $db->name = 'Read';
        $db->description = 'Read';
        $db->save();

    }
}
