<?php

namespace Database\Seeders;

use App\Models\InteractionCategory;
use Illuminate\Database\Seeder;

class InteractionCategorySeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        InteractionCategory::truncate();

        // Seed Table
        $db = new InteractionCategory;
        $db->name = 'Komplen';
        $db->description = 'Komplen';
        $db->save();

        $db = new InteractionCategory;
        $db->name = 'Pertanyaan';
        $db->description = 'Pertanyaan';
        $db->save();

    }
}
