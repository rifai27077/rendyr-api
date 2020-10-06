<?php

namespace Database\Seeders;

use App\Models\VehicleType;
use Illuminate\Database\Seeder;

class VehicleTypeSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        VehicleType::truncate();

        // Seed Table
        $db = new VehicleType;
        $db->outlet_id = 1;
        $db->name = 'Truk';
        $db->description = 'Mobil Truk';
        $db->save();

        $db = new VehicleType;
        $db->outlet_id = 1;
        $db->name = 'Minibus';
        $db->description = 'Mobil Minibus';
        $db->save();

    }
}
