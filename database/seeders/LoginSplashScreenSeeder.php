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
        $db->name = 'pexels-andrea-piacquadio-3907119-min.jpg';
        $db->is_selected = 1;
        $db->save();
        
    }
}
