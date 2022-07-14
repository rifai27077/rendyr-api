<?php

namespace Database\Seeders;

use App\Helpers\ExpenseCategoryHelper;
use App\Models\Outlet;
use Illuminate\Database\Seeder;

class ExpenseCategoryAdvanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $outlets = Outlet::select('id')->where('id', '!=', 1)->get();
        foreach ($outlets as $outlet) {
            ExpenseCategoryHelper::insertPredefinedData($outlet->id);
        }
    }

}
