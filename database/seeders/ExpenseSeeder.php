<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Expense::truncate();
        
        $db = new Expense;
        $db->outlet_id = 2;
        $db->expense_category_id = 4;
        $db->explanation = 'Belanja Harian';
        $db->description = 'description';
        $db->amount = 20000;
        $db->expense_date = date('Y-m-d H:i:s');
        $db->save();
    }
}
