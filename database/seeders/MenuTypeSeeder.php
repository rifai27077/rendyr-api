<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuType;

class MenuTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        MenuType::truncate();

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

        $db = new MenuType;
        $db->name = 'Vendor Settings';
        $db->description = '';
        $db->save();

    }
}
