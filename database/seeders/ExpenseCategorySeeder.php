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

        // for cashflow
        $db = new ExpenseCategory;
        $db->name = 'Umum';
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
        $db->name = 'Listrik dan Internet';
        $db->is_general = 1;
        $db->description = 'listrik dan internet';
        $db->save();
       
        $db = new ExpenseCategory;
        $db->name = 'Alat Tulis Kantor';
        $db->is_general = 1;
        $db->description ='alat tulis' ;
        $db->save();
      
        $db = new ExpenseCategory;
        $db->name = 'Rumah Tangga dan Peralatan';
        $db->is_general = 1;
        $db->description ='rumah tangga dan peralatan' ;
        $db->save();

        $db = new ExpenseCategory;
        $db->name = 'Elektronik';
        $db->is_general = 1;
        $db->description = 'elektronik';
        $db->save();
    }
}
