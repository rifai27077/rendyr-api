<?php

namespace Database\Seeders;

use App\Models\RoleXPermission;
use Illuminate\Database\Seeder;

class RoleXPermissionSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        RoleXPermission::truncate();

        // Seed Table
        $db = new RoleXPermission;
        $db->outlet_id = 2;
        $db->role_id = 1;
        $db->permission_id = 1;
        $db->save();

        $db = new RoleXPermission;
        $db->outlet_id = 2;
        $db->role_id = 2;
        $db->permission_id = 1;
        $db->save();

    }
}
