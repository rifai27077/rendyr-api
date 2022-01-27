<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        User::truncate();
        $i = 1;

        // Seed Table
        $db = new User;
        $db->profile_image = 'kasair/image/profile/default-profile.svg';
        $db->outlet_id = 1;
        $db->name = 'Kasair Admin';
        $db->is_active = 1;
        $db->email = 'admin@email.com';
        $db->password = Hash::make('K@5@1r2021');
        $db->absence_pin = '111111';
        $db->description = 'Akun Vendor Kasair';
        $db->save();

        // $db = new User;
        $db->profile_image = 'kasair/image/profile/default-profile.svg';
        // $db->outlet_id = 1;
        // $db->name = 'Kasair Support';
        // $db->is_active = 1;
        // $db->email = 'support@email.com';
        // $db->absence_pin = '111111';
        // $db->description = 'Akun Vendor Kasair';
        // $db->save();

        $db = new User;
        $db->profile_image = 'kasair/image/profile/default-profile.svg';
        $db->outlet_id = 2;
        $db->name = 'Doni';
        $db->is_owner = 1;
        $db->is_active = 1;
        $db->email = 'test' . $i++ . '@email.com';
        $db->password = Hash::make('K4541r');
        $db->absence_pin = '111111';
        $db->description = 'Akun Doni';
        $db->save();

        $db = new User;
        $db->profile_image = 'kasair/image/profile/default-profile.svg';
        $db->outlet_id = 2;
        $db->name = 'Herman';
        $db->is_owner = 0;
        $db->is_active = 1;
        $db->email = 'test' . $i++ . '@email.com';
        $db->password = Hash::make('K4541r');
        $db->absence_pin = '111111';
        $db->description = 'Akun Herman';
        $db->save();

        $db = new User;
        $db->profile_image = 'kasair/image/profile/default-profile.svg';
        $db->outlet_id = 2;
        $db->name = 'Fatha';
        $db->is_owner = 0;
        $db->is_active = 1;
        $db->email = 'test' . $i++ . '@email.com';
        $db->password = Hash::make('K4541r');
        $db->absence_pin = '111111';
        $db->description = 'Akun Fatha';
        $db->save();

        $db = new User;
        $db->profile_image = 'kasair/image/profile/default-profile.svg';
        $db->outlet_id = 2;
        $db->name = 'Rangga';
        $db->is_active = 1;
        $db->is_owner = 0;
        $db->email = 'test' . $i++ . '@email.com';
        $db->password = Hash::make('K4541r');
        $db->absence_pin = '111111';
        $db->description = 'Akun Rangga';
        $db->save();

        $db = new User;
        $db->profile_image = 'kasair/image/profile/default-profile.svg';
        $db->outlet_id = 2;
        $db->name = 'Siti';
        $db->is_active = 1;
        $db->is_owner = 0;
        $db->email = 'test' . $i++ . '@email.com';
        $db->password = Hash::make('K4541r');
        $db->absence_pin = '111111';
        $db->description = 'Akun siti';
        $db->save();
    }
}
