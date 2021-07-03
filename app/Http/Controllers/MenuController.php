<?php

namespace App\Http\Controllers;

use App\Models\Menu;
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

    public function getShortcutMenu(Request $req)
    {
        try {
            $data = Menu::whereIn('order', [11, 12, 13, 14, 15, 16])->get();
            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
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
