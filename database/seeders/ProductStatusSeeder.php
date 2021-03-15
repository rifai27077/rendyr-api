<?php

namespace Database\Seeders;

use App\Models\ProductStatus;
use Illuminate\Database\Seeder;

class ProductStatusSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        ProductStatus::truncate();

        // Seed Table

        // Status
        // new order
        $db = new ProductStatus;
        // $db->id = 1;
        $db->name = 'Pesanan Baru';
        $db->description = 'Status bila ada pesanan baru';
        $db->save();

        //order on process
        $db = new ProductStatus;
        // $db->id = 2;
        $db->name = 'Pesanan Diproses';
        $db->description = 'Status bila ada pesanan sedang diproses';
        $db->save();

        // order on finish
        $db = new ProductStatus;
        // $db->id = 3;
        $db->name = 'Pesanan Dibuat';
        $db->description = 'Status bila ada pesanan telah selesai dibuat';
        $db->save();

        

    }

}
