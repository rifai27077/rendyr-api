<?php

namespace Database\Seeders;

use App\Models\Outlet;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Outlet::truncate();

        // Seed Table
        $data = new Outlet;
        $data->company_id = 1;
        $data->name = 'Cabang Kisamaun';
        $data->address = 'Tangerang';
        $data->longitude = '20';
        $data->latitude = '50';
        $data->image = '';
        $data->splash_screen = '';
        $data->description = 'JL Kisamaun';
        $data->save();
            
        $data = new Outlet;
        $data->company_id = 1;
        $data->name = 'Cabang Merdeka';
        $data->address = 'Jakarta';
        $data->longitude = '20';
        $data->latitude = '50';
        $data->image = '';
        $data->splash_screen = '';
        $data->description = 'JL Merdeka';
        $data->save();

    }
}
