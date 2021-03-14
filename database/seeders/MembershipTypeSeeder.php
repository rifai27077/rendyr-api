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
        $db->name = 'General';
        $db->description = 'Tipe membership untuk umum';
        $db->save();

    }
}
