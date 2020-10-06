<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Company::truncate();

        // Seed Table
        $db = new Company;
        $db->name = 'CV WellMagic';
        $db->address = 'Jakarta';
        $db->longitude = '20';
        $db->latitude = '50';
        $db->image = '';
        $db->splash_screen = '';
        $db->description = 'Bergerak di IT Software Solution';
        $db->save();
            
        $db = new Company;
        $db->name = 'PT Air Sejahtera';
        $db->address = 'Jakarta';
        $db->longitude = '20';
        $db->latitude = '50';
        $db->image = '';
        $db->splash_screen = '';
        $db->description = 'Bergerak di Pengairan Sawah';
        $db->save();

    }
}
