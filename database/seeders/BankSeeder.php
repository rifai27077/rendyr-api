<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Bank::truncate();

        // Seed Table
        $db = new Bank;
        $db->name = 'BCA';
        $db->description = 'Bank BCA';
        $db->save();

        $db = new Bank;
        $db->name = 'BRI';
        $db->description = 'Bank BRI';
        $db->save();

    }
}
