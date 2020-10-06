<?php

namespace Database\Seeders;

use App\Models\PromoType;
use Illuminate\Database\Seeder;

class PromoTypeSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        PromoType::truncate();

        // Seed Table
        $db = new PromoType;
        $db->outlet_id = 1;
        $db->name = 'Tipe Promo 1';
        $db->description = 'Ini Tipe Promo 1';
        $db->save();

        $db = new PromoType;
        $db->outlet_id = 1;
        $db->name = 'Tipe Promo 2';
        $db->description = 'Ini Tipe Promo 2';
        $db->save();
        
    }
}
