<?php

namespace App\Http\Controllers;

use App\Models\NavbarMenu;
use Illuminate\Http\Request;
use App\Helpers\MenuHelper;
use App\Models\Menu;
use App\Models\MenuXRole;

class NavbarMenuController extends Controller
{

    // fetch
    public function fetch(Request $req, $roleId, $outletId)
    {
        $check = MenuXRole::where([
            ['role_id', $roleId],
            ['outlet_id', $outletId]
        ]);
        $exist = $check->count() != 0 ? true : false;
        $ids = NavbarMenu::select('menu_id')->get()->pluck('menu_id');
        $data = MenuHelper::menuEagerLoad(new Menu(), $roleId, $outletId, $exist, $ids)->get();
        return response()->json($data);
    }

}
