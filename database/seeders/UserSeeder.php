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
        $db->name = 'Asep';
        $db->absence_pin = '1234';
        $db->description = 'Akun Asep';
        $db->save();

        $db = new User;
        $db->outlet_id = 1;
        $db->name = 'Gondrong';
        $db->absence_pin = '1234';
        $db->description = 'Akun Gondrong';
        $db->save();

        $db = new User;
        $db->outlet_id = 1;
        $db->name = 'Herman';
        $db->absence_pin = '1234';
        $db->description = 'Akun Herman';
        $db->save();

    }
}
