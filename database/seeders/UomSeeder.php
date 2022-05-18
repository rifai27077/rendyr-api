<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Uom;

class UomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        Uom::truncate();

        // Seed Table
        $db = new Uom;
        $db->name = 'Kilogram';
        $db->description = 'Kilogram';
        $db->save();

        $db = new Uom;
        $db->name = 'Liter';
        $db->description = 'Liter';
        $db->save();

        $db = new Uom;
        $db->name = 'Galon';
        $db->description = 'Galon';
        $db->save();

        $db = new Uom;
        $db->name = 'Pcs';
        $db->description = 'Pcs';
        $db->save();

        $db = new Uom;
        $db->name = 'Lusin';
        $db->description = 'Lusin';
        $db->save();

        $db = new Uom;
        $db->name = 'Hari';
        $db->description = 'Hari';
        $db->save();

        $db = new Uom;
        $db->name = 'Kotak';
        $db->description = 'Kotak';
        $db->save();

        $db = new Uom;
        $db->name = 'Porsi';
        $db->description = 'Porsi';
        $db->save();

    }
}
