<?php

namespace Database\Seeders;

use App\Models\ModeXOrderType;
use Illuminate\Database\Seeder;

class ModeXOrderTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ModeXOrderType::truncate();

        $retailType = [1, 2, 3, 4, 5, 6];
        $laundryType = [1, 3, 5, 7];
        $carType = [1, 5, 6, 7];
        $serviceType = [1, 5, 6];

        $carModeId = [5, 7];
        $serviceModeId = [6, 8, 9];

        // seed retail
        foreach ($retailType as $retail) {
            $db = new ModeXOrderType;
            $db->mode_id = 3;
            $db->order_type_id = $retail;
            $db->save();
        }

        // seed laundry
        foreach ($laundryType as $laundry) {
            $db = new ModeXOrderType;
            $db->mode_id = 4;
            $db->order_type_id = $laundry;
            $db->save();
        }

        // seed carwash and workshop
        foreach ($carType as $car) {
            foreach ($carModeId as $carId) {
                $db = new ModeXOrderType;
                $db->mode_id = $carId;
                $db->order_type_id = $car;
                $db->save();
            }
        }

        // seed service mode        
        foreach ($serviceType as $service) {
            foreach ($serviceModeId as $serviceId) {
                $db = new ModeXOrderType;
                $db->mode_id = $serviceId;
                $db->order_type_id = $service;
                $db->save();
            }
        }
    }
}
