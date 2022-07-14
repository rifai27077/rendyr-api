<?php

namespace Database\Seeders;

use App\Helpers\OutletXUomHelper;
use App\Models\Outlet;
use App\Models\OutletXUom;
use Illuminate\Database\Seeder;

class OutletXUomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate
        OutletXUom::truncate();

        // seed
        $outlets = Outlet::select('id')->where('id', '!=', 1)->get();
        foreach ($outlets as $outlet) {
            OutletXUomHelper::insertPredefinedData($outlet->id);
        }
    }

}
