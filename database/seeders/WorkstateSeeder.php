<?php

namespace Database\Seeders;

use App\Models\Workstate;
use Illuminate\Database\Seeder;

class WorkstateSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Workstate::truncate();

        // Seed Table
        $db = new Workstate;
        $db->outlet_id = 1;
        $db->name = 'Diproses';
        $db->description = 'Diproses';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 1;
        $db->name = 'Dikirim';
        $db->description = 'Dikirim';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 1;
        $db->name = 'Diterima';
        $db->description = 'Diterima';
        $db->save();
        
    }

}
