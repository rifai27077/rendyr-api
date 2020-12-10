<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\DB;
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
        DB::table('expense_category')->insert([
            'name' => 'Kategori Umum'
        ]);
        DB::table('expense_category')->insert([
            'name' => 'Kategori Stok Material'
        ]);
        DB::table('expense_category')->insert([
            'name' => 'kategori Penggajian'
        ]);
        DB::table('expense_category')->insert([
            'name' => 'Kategori Lainnya'
        ]);
    }
}
