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
        $db->name = 'Struk 1';
        $db->description = 'Struct Pertama';
        $db->save();

        $db = new Struct;
        $db->name = 'Struk 2';
        $db->description = 'Struct Kedua';
        $db->save();

        $db = new Struct;
        $db->name = 'Struk 3';
        $db->description = 'Struct Kedua';
        $db->save();

        $db = new Struct;
        $db->name = 'Struk 4';
        $db->description = 'Struct Kedua';
        $db->save();

    }
}
