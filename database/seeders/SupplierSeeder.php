<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Truncate Table
        Supplier::truncate();

        // Seed Table
        $db = new Supplier;
        $db->outlet_id = 2;
        $db->name = 'Supplier Name 1';
        $db->phone = '0022889911';
        $db->address = 'Alamat Supplier 1';
        $db->save();

        $db = new Supplier;
        $db->outlet_id = 2;
        $db->name = 'Supplier Name 2';
        $db->phone = '0022889911';
        $db->address = 'Alamat Supplier 2';
        $db->save();
    }
}
