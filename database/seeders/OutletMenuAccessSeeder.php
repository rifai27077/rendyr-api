<?php

namespace Database\Seeders;

use App\Helpers\Constant;
use App\Models\MenuXRole;
use App\Models\Outlet;
use App\Models\OutletMenuAccess;
use Illuminate\Database\Seeder;

class OutletMenuAccessSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate
        OutletMenuAccess::truncate();

        // seed
        $arr = [];
        $outlets = Outlet::where('id', '!=', 1)->get();
        foreach ($outlets as $outlet) {
            $predefined = MenuXRole::whereNotIn('role_id', [4, 7])
                ->whereNotIn('menu_id', Constant::$UNUSED_MENU_IDS)
                ->get();
            foreach ($predefined as $value) {
                array_push($arr, [
                    'menu_id' => $value->menu_id,
                    'role_id' => $value->role_id,
                    'is_default' => $value->is_default
                ]);
            }
            $db = new OutletMenuAccess();
            $db->outlet_id = $outlet->id;
            $db->access = json_encode($arr);
            $db->save();
        }
        // seed for vendor
        $arr = [];
        $predefined = MenuXRole::whereIn('role_id', [4, 7])->get();
        foreach ($predefined as $value) {
            array_push($arr, [
                'menu_id' => $value->menu_id,
                'role_id' => $value->role_id,
                'is_default' => $value->is_default
            ]);
        }
        $db = new OutletMenuAccess();
        $db->outlet_id = 1;
        $db->access = json_encode($arr);
        $db->save();
    }

}
