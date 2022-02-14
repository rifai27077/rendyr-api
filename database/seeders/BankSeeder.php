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
        $db->image = 'kasair/image/bank/bank-bca.png';
        $db->description = 'Bank BCA';
        $db->save();

        $db = new Bank;
        $db->name = 'BRI';
        $db->image = 'kasair/image/bank/bank-bri.png';
        $db->description = 'Bank BRI';
        $db->save();

        $db = new Bank;
        $db->name = 'BNI';
        $db->image = 'kasair/image/bank/bank-bni.png';
        $db->description = 'Bank BNI';
        $db->save();

        $db = new Bank;
        $db->name = 'Mandiri';
        $db->image = 'kasair/image/bank/bank-mandiri.png';
        $db->description = 'Bank Mandiri';
        $db->save();

    }
}
