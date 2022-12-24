<?php

namespace App\Helpers;

use App\Models\Menu;
use App\Models\MenuGroup;
use App\Models\NavbarMenu;
use App\Models\OutletMenuAccess;
use Illuminate\Database\Eloquent\Builder;

class MenuHelper
{

    public static function getOutletAccessMenu($outletId)
    {
        return OutletMenuAccess::select('id', 'access')->where('outlet_id', $outletId)->first();
    }

    public static function getSidebar($roleId, $outletId, $menuGroupId = null)
    {
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($outletId);
        if (!$outletMenuAccess)
            return false;
        $access = json_decode($outletMenuAccess->access);
        $data = MenuGroup::select('id', 'name', 'icon', 'is_showed');
        if ($menuGroupId) {
            $data = $data->where('id', $menuGroupId);
        }
        $data = $data->with(['menus' => function ($query) use ($roleId, $access) {
            $query->select('id', 'menu_group_id', 'name', 'navigation_to', 'icon_url', 'android_icon', 'is_disabled_when_expired');
            MenuHelper::menuEagerLoad($query, $access, $roleId);
        }])->whereHas('menus', function (Builder $query) use ($roleId, $access) {
            MenuHelper::menuEagerLoad($query, $access, $roleId);
        });
        if ($menuGroupId) return $data->first();
        return $data->get();
    }

    public static function getAccess($roleId, $outletId)
    {
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($outletId);
        if (!$outletMenuAccess)
            return false;
        $arr = [];
        $access = json_decode($outletMenuAccess->access);
        foreach($access as $value) {
            if ($value->role_id == $roleId) array_push($arr, $value);
        }
        return $arr;
    }

    public static function getNavbar($roleId, $outletId)
    {
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($outletId);
        if (!$outletMenuAccess)
            return false;
        $access = json_decode($outletMenuAccess->access);
        $menuIds = collect(NavbarMenu::select('menu_id')->get()->pluck('menu_id'))->toArray();
        $data = MenuHelper::menuEagerLoad(new Menu(), $access, $roleId, $menuIds, true)->get();
        return $data;
    }

    public static function getAccessableMenuDir($roleId, $outletId)
    {
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($outletId);
        if (!$outletMenuAccess)
            return false;
        $access = json_decode($outletMenuAccess->access);
        $data = MenuHelper::menuEagerLoad(Menu::select('menu_group_id', 'navigation_to'), $access, $roleId, null, true)->get();
        return $data;
    }

    public function menuEagerLoad($query, $access, $roleId, $sentMenuIds = null, $returnValue = false)
    {
        $menuIds = [];
        if ($sentMenuIds) {
            foreach ($access as $value) {
                if (in_array($value->menu_id, $sentMenuIds) && $value->role_id == $roleId) array_push($menuIds, $value->menu_id);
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
