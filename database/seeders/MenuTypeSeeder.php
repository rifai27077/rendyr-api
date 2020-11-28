<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MenuTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $db = new MenuType;
        $db->name = 'Vendor';
        $db->description = '';
        $db->save();

        $db = new MenuType;
        $db->name = 'Main';
        $db->description = '';
        $db->save();

        $db = new MenuType;
        $db->name = 'Master';
        $db->description = '';
        $db->save();

        $db = new MenuType;
        $db->name = 'Report';
        $db->description = '';
        $db->save();

    }
}
