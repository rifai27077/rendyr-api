<?php

namespace App\Helpers;

use App\Models\Menu;
use App\Models\MenuGroup;
use App\Models\MenuXRole;
use Illuminate\Database\Eloquent\Builder;

class MenuHelper
{

    public static function menuEagerLoad($query, $roleId, $outletId, $exist, $ids = null)
    {
        if ($ids)
            $query = $query->whereIn('id', $ids);
        $query->where('menu_type_id', 2)->whereHas('menuXRole', function (Builder $role) use ($roleId, $outletId, $exist) {
            if ($exist)
                $role->where([
                    ['role_id', $roleId],
                    ['outlet_id', $outletId]
                ]);
            else
                $role->where('role_id', $roleId);
        });
        if ($ids)
            return $query;
        else
            $query->orderBy('order');
    }

    public static function getAccessableMenuDir($roleId, $outletId)
    {
        return Menu::select('navigation_to')->where('menu_type_id', 2)->whereHas('menuXRole', function (Builder $query) use ($roleId, $outletId) {
            $query->where([
                ['role_id', $roleId],
                ['outlet_id', $outletId]
            ]);
        })->get()->pluck('navigation_to');
    }

    public static function getSidebar($roleId, $outletId)
    {
        $check = MenuXRole::where([
            ['role_id', $roleId],
            ['outlet_id', $outletId]
        ]);
        $exist = $check->count() != 0 ? true : false;
        $data = MenuGroup::with(['menus' => function ($query) use ($roleId, $outletId, $exist) {
            MenuHelper::menuEagerLoad($query, $roleId, $outletId, $exist);
        }])->whereHas('menus', function (Builder $query) use ($roleId, $outletId, $exist) {
            MenuHelper::menuEagerLoad($query, $roleId, $outletId, $exist);
        })->get();
        return $data;
    }
}
