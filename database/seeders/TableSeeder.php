<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Tables;

class TableSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Tables::truncate();

        // Seed Table
        $db = new Tables;
        $db->outlet_id = 2;
        $db->name = 'Meja 1';
        $db->floor = 'lantai 1';
        $db->save();

        $db = new Tables;
        $db->outlet_id = 2;
        $db->name = 'Meja 2';
        $db->floor = 'lantai 1';
        $db->save();
        
        $db = new Tables;
        $db->outlet_id = 2;
        $db->name = 'Meja 3';
        $db->floor = 'lantai 1';
        $db->save();

        $db = new Tables;
        $db->outlet_id = 2;
        $db->name = 'Meja 4';
        $db->floor = 'lantai 1';
        $db->save();

        $db = new Tables;
        $db->outlet_id = 2;
        $db->name = 'Meja 5';
        $db->floor = 'lantai 1';
        $db->save();
    }
}
