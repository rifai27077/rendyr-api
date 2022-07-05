<?php

namespace Database\Seeders;

use App\Models\MenuXRole;
use App\Models\Outlet;
use Illuminate\Database\Seeder;

class MenuXRoleAdvanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // duplicate data
        $outlets = Outlet::where('id', '!=', 1)->get();
        $menuXRoles = MenuXRole::where('outlet_id', 0)->get();
        foreach ($outlets as $outlet) {
            foreach($menuXRoles as $menuXRole) {
                $newMenuXRole = $menuXRole->replicate();
                $newMenuXRole->outlet_id = $outlet->id;
                $newMenuXRole->save();
            }
        }
        // duplicate for vendor
        $outlets = Outlet::where('id', 1)->get();
        $menuXRoles = MenuXRole::where('outlet_id', 0)->whereIn('role_id', [4, 7])->get();
        foreach ($outlets as $outlet) {
            foreach($menuXRoles as $menuXRole) {
                $newMenuXRole = $menuXRole->replicate();
                $newMenuXRole->outlet_id = $outlet->id;
                $newMenuXRole->save();
            }
        }
    }

    public function duplicate()
    {
        $data = [];
        $outlets = Outlet::where('id', '!=', 1)->get();
        $menuXRoles = MenuXRole::where('outlet_id', 0)->get();
        foreach ($outlets as $outlet) {
            foreach($menuXRoles as $menuXRole) {
                array_push($data, [
                    'menu_id' => $menuXRole->menu_id,
                    'outlet_id' => $outlet->id
                ]);
            }
        }
        // duplicate for vendor
        $outlets = Outlet::where('id', 1)->get();
        $menuXRoles = MenuXRole::where('outlet_id', 0)->whereIn('role_id', [4, 7])->get();
        foreach ($outlets as $outlet) {
            foreach ($menuXRoles as $menuXRole) {
                array_push($data, [
                    'menu_id' => $menuXRole->menu_id,
                    'outlet_id' => $outlet->id
                ]);
            }
        }
        MenuXRole::insert($data);
    }

}
