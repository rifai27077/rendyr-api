<?php

namespace Database\Seeders;

use App\Models\NavbarMenu;
use Illuminate\Database\Seeder;

class NavbarMenuSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        NavbarMenu::truncate();

        $db = new NavbarMenu;
        $db->menu_id = 2;
        $db->save();

        $db = new NavbarMenu;
        $db->menu_id = 63;
        $db->save();

        $db = new NavbarMenu;
        $db->menu_id = 4;
        $db->save();

        $db = new NavbarMenu;
        $db->menu_id = 6;
        $db->save();

        $db = new NavbarMenu;
        $db->menu_id = 11;
        $db->save();

        $db = new NavbarMenu;
        $db->menu_id = 16;
        $db->save();
    }

}
