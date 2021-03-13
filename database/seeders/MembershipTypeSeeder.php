<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipType;

class MembershipTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        MembershipType::truncate();

        // Seed Table
        $db = new MembershipType;
        $db->name = 'Pengguna Baru';
        $db->description = 'Pengguna Baru';
        $db->save();

        $db = new MembershipType;
        $db->name = 'Pelanggan Tetap';
        $db->description = 'Pelanggan Tetap';
        $db->save();

    }
}
