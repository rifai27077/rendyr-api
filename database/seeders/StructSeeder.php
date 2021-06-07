<?php

namespace Database\Seeders;

use App\Models\Struct;
use Illuminate\Database\Seeder;

class StructSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Struct::truncate();

        $db = new Struct;
        $db->name = 'Preset 1';
        $db->description = 'Preset Pertama';
        $db->save();

        $db = new Struct;
        $db->name = 'Preset 2';
        $db->description = 'Preset Kedua';
        $db->save();

        $db = new Struct;
        $db->name = 'Preset 3 QR link order';
        $db->description = 'Preset Ketiga';
        $db->save();

        $db = new Struct;
        $db->name = 'Preset 4 QR link order';
        $db->description = 'Preset Keempat';
        $db->save();

        $db = new Struct;
        $db->name = 'Preset 5 QR sosmed / website';
        $db->description = 'Preset Kelima';
        $db->save();

        $db = new Struct;
        $db->name = 'Preset 6 QR sosmed / website';
        $db->description = 'Preset Keenam';
        $db->save();

    }
}
