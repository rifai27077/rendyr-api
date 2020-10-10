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
        $db->name = 'Simpan';
        $db->description = 'Simpan';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 1;
        $db->name = 'Bayar';
        $db->description = 'Bayar';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 1;
        $db->name = 'Selesai';
        $db->description = 'Selesai';
        $db->save();
        
    }

}
