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

        ExpenseCategory::insert([
            'name' => 'Kategori Umum'
        ]);
        ExpenseCategory::insert([
            'name' => 'Kategori Stok Material'
        ]);
        ExpenseCategory::insert([
            'name' => 'kategori Penggajian'
        ]);
        ExpenseCategory::insert([
            'name' => 'Kategori Lainnya'
        ]);
    }
}
