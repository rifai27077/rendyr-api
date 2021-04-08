<?php

namespace Database\Seeders;

use App\Models\UserXRole;
use Illuminate\Database\Seeder;

class UserXRoleSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        UserXRole::truncate();

        // Seed Table
        $db = new UserXRole;
        $db->outlet_id = 1;
        $db->user_id = 1;
        $db->role_id = 4;
        $db->save();

        // $db = new UserXRole;
        // $db->outlet_id = 1;
        // $db->user_id = 2;
        // $db->role_id = 5;
        // $db->save();

        $db = new UserXRole;
        $db->outlet_id = 2;
        $db->user_id = 2;
        $db->role_id = 1;
        $db->save();

        $db = new UserXRole;
        $db->outlet_id = 2;
        $db->user_id = 3;
        $db->role_id = 2;
        $db->save();

        $db = new UserXRole;
        $db->outlet_id = 2;
        $db->user_id = 4;
        $db->role_id = 3;
        $db->save();

        $db = new UserXRole;
        $db->outlet_id = 2;
        $db->user_id = 5;
        $db->role_id = 5;
        $db->save();

        $db = new UserXRole;
        $db->outlet_id = 2;
        $db->user_id = 6;
        $db->role_id = 6;
        $db->save();

        $db = new UserXRole;
        $db->outlet_id = 3;
        $db->user_id = 7;
        $db->role_id = 1;
        $db->save();
    }

}
