<?php

namespace Database\Seeders;

use App\Models\SellingType;
use Illuminate\Database\Seeder;

class SellingTypeSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        SellingType::truncate();

        // Seed Table
        $db = new SellingType;
        $db->outlet_id = 1;
        $db->name = 'Produk Resmi Toko';
        $db->description = 'Produk Resmi Toko';
        $db->save();

        $db = new SellingType;
        $db->outlet_id = 1;
        $db->name = 'Produk Luar Toko';
        $db->description = 'Produk Luar Toko';
        $db->save();
            
    }
}
