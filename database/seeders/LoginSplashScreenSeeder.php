<?php

namespace Database\Seeders;

use App\Models\LoginSplashScreen;
use Illuminate\Database\Seeder;

class LoginSplashScreenSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        LoginSplashScreen::truncate();

        // Seed Table
        $db = new LoginSplashScreen;
        $db->name = 'kasair/image/resources/poster-login-kasair-utama.png';
        $db->is_selected = 1;
        $db->is_selected_register_page = 1;
        $db->save();

    }
}
