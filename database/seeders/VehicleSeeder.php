<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Vehicle::truncate();

        // Seed Table
        $db = new Vehicle;
        $db->outlet_id = 1;
        $db->vehicle_type_id = 1;
        $db->name = 'Toyota Dyna';
        $db->description = 'Mobil Truk';
        $db->save();

        $db = new Vehicle;
        $db->outlet_id = 1;
        $db->vehicle_type_id = 2;
        $db->name = 'Suzuki Carry';
        $db->description = 'Mobil Minibus';
        $db->save();

    }
}
