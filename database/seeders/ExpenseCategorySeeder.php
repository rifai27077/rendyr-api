<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // Truncate Table
        ExpenseCategory::truncate();

        $db = new ExpenseCategory;
        $db->name = 'Umum';
        $db->is_general = 1;
        $db->description = 'Umum';
        $db->save();

        $db = new ExpenseCategory;
        $db->name = 'Stok Material';
        $db->description = 'Stok Material';
        $db->save();

        $db = new ExpenseCategory;
        $db->name = 'Penggajian';
        $db->description = 'Penggajian';
        $db->save();

        $db = new ExpenseCategory;
        $db->name = 'Lainnya';
        $db->is_general = 1;
        $db->description = 'Lainnya';
        $db->save();

        $db = new ExpenseCategory;
        $db->name = 'Umum Listrik';
        $db->is_general = 1;
        $db->description = 'Umum Listrik';
        $db->save();

        $db = new ExpenseCategory;
        $db->name = 'Umum Air';
        $db->is_general = 1;
        $db->description = 'Umum Air';
        $db->save();
    }
}
