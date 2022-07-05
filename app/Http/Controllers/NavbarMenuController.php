<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\MenuHelper;

class NavbarMenuController extends Controller
{

    // fetch
    public function fetch(Request $req, $roleId, $outletId)
    {
        $data = MenuHelper::getNavbar($roleId, $outletId);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

}
