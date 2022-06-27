<?php

namespace App\Helpers;

use App\Models\MenuGroup;
use App\Models\MenuXRole;
use Illuminate\Database\Eloquent\Builder;

class MenuHelper
{

    public static function menuEagerLoad($query, $id, $outletId, $exist)
    {
        $query->whereHas('menuXRole', function (Builder $role) use ($id, $outletId, $exist) {
            if ($exist) {
                $role->where([
                    ['role_id', $id],
                    ['outlet_id', $outletId]
                ]);
            } else {
                $role->where('role_id', $id);
            }
        })->where('menu_type_id', 2)->orderBy('order');
    }

    public static function getSidebar($id, $outletId)
    {
        $check = MenuXRole::where([
            ['role_id', $id],
            ['outlet_id', $outletId]
        ]);
        $exist = $check->count() != 0 ? true : false;
        $data = MenuGroup::with(['menus' => function ($query) use ($id, $outletId, $exist) {
            MenuHelper::menuEagerLoad($query, $id, $outletId, $exist);
        }])->get();
        return $data;
    }

}
