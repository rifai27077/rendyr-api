<?php

namespace Database\Seeders;

use App\Models\CashFlow;
use Illuminate\Database\Seeder;

class CashFlowSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        CashFlow::truncate();

        // Seed Table
        $db = new CashFlow;
        $db->outlet_id = 2;
        $db->name = 'Beli Rokok';
        $db->is_debit = 0;
        $db->amount = 10000;
        $db->account_balance = 20000;
        $db->transaction_date = date('Y-m-d');
        $db->save();

        $db = new CashFlow;
        $db->outlet_id = 2;
        $db->name = 'Beli Tissue';
        $db->is_debit = 0;
        $db->amount = 5000;
        $db->account_balance = 15000;
        $db->transaction_date = date('Y-m-d');
        $db->save();
        
    }
}
