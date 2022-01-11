<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Helpers\MenuHelper;
use App\Models\Menu;
use App\Models\MenuGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MenuController extends Controller
{

    //Master
    public function get_vendor()
    {
        try {

            // Query Data
            $data = Menu::whereHas('menuXRole', function (Builder $role) {
                $role->where('role_id', 4);
            })->where('menu_type_id', 1)->orderBy('order', 'asc')->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }



    //Master
    public function get_master($id)
    {
        try {

            $data = Menu::whereHas('menuXRole', function (Builder $role) use ($id) {
                $role->where('role_id', $id);
            })->where('menu_type_id', 3)->orderBy('order', 'asc')->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function get_sidebar($id)
    {
        try {
            // Query Data
            $data = Menu::whereHas('menuXRole', function (Builder $role) use ($id) {
                $role->where('role_id', $id);
            })->where('menu_type_id', 2)->orderBy('order', 'ASC')->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getNewSidebar($id)
    {
        try {
            $data = MenuGroup::with(['menus' => function ($query) use ($id) {
                MenuHelper::menuEagerLoad($query, $id);
            }])->whereHas('menus', function (Builder $query) use ($id) {
                MenuHelper::menuEagerLoad($query, $id);
            })->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSidebarAndroid($id)
    {
        try {
            // // Query Data
            // $data = Menu::whereHas('menuXRole', function (Builder $role) use ($id) {
            //     $role->where('role_id', $id);
            // })->where('menu_type_id', 2)->orderBy('order', 'ASC')->get();
            // $arr = MenuHelper::newTransformAndroid($data, $id);
            // // Return JSON
            // return response()->json($arr);
            $data = MenuGroup::with(['menus' => function ($query) use ($id) {
                MenuHelper::menuEagerLoad($query, $id);
            }])->whereHas('menus', function (Builder $query) use ($id) {
                MenuHelper::menuEagerLoad($query, $id);
            })->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function get_report($id)
    {
        try {

            // Query Data
            $data = Menu::whereHas('menuXRole', function (Builder $role) use ($id) {
                $role->where('role_id', $id);
            })->where('menu_type_id', 4)->orderBy('order', 'asc')->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function get_vendorSetting()
    {
        try {

            // Query Data
            $data = Menu::whereHas('menuXRole', function (Builder $role) {
                $role->where('role_id', 4);
            })->where('menu_type_id', 5)->orderBy('order', 'asc')->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getProductMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_PRODUK)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getInventoryMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_RESEP)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMembershipMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_MEMBERSHIP)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSplitPrinterMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_PRODUKSI)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getFinanceMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_KEUANGAN)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSelfServiceMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_SELF_SERVICE)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getReportMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_LAPORAN)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getOutletMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_OUTLET)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSettingMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_PENGATURAN)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getBusinessMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_BISNIS)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSalesMenu(Request $req)
    {
        try {
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            })->where('menu_group_id', Constant::$GROUP_PENJUALAN)->orderBy('order')->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get hint
    public function getHint($id)
    {
        $text = Menu::find($id)->description ?? 'Belum ada Info';
        return response()->json($text, 200);
    }


    // Check User Access
    // public function checkUserAccess(Request $req)
    // {
    //     try {

    //         $access = MenuXRole::where([
    //             ['role_id', $req->role_id],
    //             ['menu_id', $req->menu_id]
    //         ])->count();

    //         $access != 0 ? $response = true : $response = false;

    //         // Return JSON
    //         return response()->json($response);

    //     } catch (\Exception $e) {

    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);

    //     }
    // }

}
