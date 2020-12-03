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
        $db->outlet_id = 2;
        $db->name = 'Pengguna Baru';
        $db->description = 'Pengguna Baru';
        $db->save();

        $db = new PromoType;
        $db->outlet_id = 2;
        $db->name = 'Pelanggan Tetap';
        $db->description = 'Pelanggan Tetap';
        $db->save();
        
    }
}
