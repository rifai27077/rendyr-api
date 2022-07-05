<?php

namespace App\Helpers;

use App\Models\Menu;
use App\Models\MenuGroup;
use App\Models\NavbarMenu;
use App\Models\OutletMenuAccess;
use Illuminate\Database\Eloquent\Builder;
use stdClass;

class MenuHelper
{

    public static function getOutletAccessMenu($outletId)
    {
        return OutletMenuAccess::where('outlet_id', $outletId)->first();
    }

    public static function getSidebar($roleId, $outletId, $menuGroupId = null)
    {
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($outletId);
        if (!$outletMenuAccess)
            return false;
        $access = json_decode($outletMenuAccess->access);
        $data = MenuGroup::select('id', 'name');
        if ($menuGroupId) {
            $data = $data->where('id', $menuGroupId);
        }
        $data = $data->with(['menus' => function ($query) use ($roleId, $access) {
            $query->select('id', 'menu_group_id', 'name', 'navigation_to', 'icon_url', 'android_icon');
            MenuHelper::menuEagerLoad($query, $access, $roleId);
        }])->whereHas('menus', function (Builder $query) use ($roleId, $access) {
            MenuHelper::menuEagerLoad($query, $access, $roleId);
        });
        if ($menuGroupId) return $data->first();
        return $data->get();
    }

    public static function getNavbar($roleId, $outletId)
    {
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($outletId);
        if (!$outletMenuAccess)
            return false;
        $access = json_decode($outletMenuAccess->access);
        $menuIds = NavbarMenu::select('menu_id')->get()->pluck('menu_id');
        $data = MenuHelper::menuEagerLoad(new Menu(), $access, $roleId, $menuIds, true)->get();
        return $data;
    }

    public static function getAccessableMenuDir($roleId, $outletId)
    {
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($outletId);
        if (!$outletMenuAccess)
            return false;
        $access = json_decode($outletMenuAccess->access);
        $data = MenuHelper::menuEagerLoad(Menu::select('menu_group_id', 'navigation_to'), $access, $roleId, null, true)->get()->pluck('menu_group_id', 'navigation_to');
        return collect($data)->toArray();
    }

    public function menuEagerLoad($query, $access, $roleId, $sentMenuIds = null, $returnValue = false)
    {
        $menuIds = [];
        if ($sentMenuIds) {
            foreach ($sentMenuIds as $value) {
                $obj = new stdClass();
                $obj->menu_id = $value;
                $obj->role_id = $roleId;
                if (in_array($obj, $access)) array_push($menuIds, $value);
            }
            $query = $query->whereIn('id', $menuIds)->orderBy('order');
        } else {
            foreach ($access as $value) {
                if ($value->role_id == $roleId) array_push($menuIds, $value->menu_id);
            }
            $query = $query->whereIn('id', $menuIds)->orderBy('order');
        }
        if ($returnValue) return $query;
    }

}
