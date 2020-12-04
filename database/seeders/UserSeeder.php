<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        User::truncate();

        // Seed Table
        $db = new User;
        $db->outlet_id = 1;
        $db->name = 'Kasair Admin';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun Vendor Kasair';
        $db->save();

        $db = new User;
        $db->outlet_id = 1;
        $db->name = 'Kasair Support';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun Vendor Kasair';
        $db->save();

        $db = new User;
        $db->outlet_id = 2;
        $db->name = 'Doni';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun Doni';
        $db->save();

        $db = new User;
        $db->outlet_id = 2;
        $db->name = 'Herman';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun Herman';
        $db->save();

        $db = new User;
        $db->outlet_id = 3;
        $db->name = 'Rahmad';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun Rahmad';
        $db->save();

        $db = new User;
        $db->outlet_id = 2;
        $db->name = 'Fatha';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun Fatha';
        $db->save();

        $db = new User;
        $db->outlet_id = 3;
        $db->name = 'Rangga';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun Rangga';
        $db->save();

        $db = new User;
        $db->outlet_id = 3;
        $db->name = 'Siti';
        $db->is_active = 1;
        $db->absence_pin = '111111';
        $db->description = 'Akun siti';
        $db->save();
    }
}
