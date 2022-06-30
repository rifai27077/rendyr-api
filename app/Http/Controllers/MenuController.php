<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Helpers\MenuHelper;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = Menu::where('outlet_id', $req->outlet_id);
        return DataTables::of($data->get())
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    // Master
    public function get_vendor($roleId)
    {
        // Query Data
        $data = Menu::whereHas('menuXRole', function (Builder $role) use ($roleId) {
            $role->where('role_id', $roleId);
        })->where('menu_type_id', 1)->orderBy('order', 'asc')->get();
        // Return JSON
        return response()->json($data);
    }

    // Master
    public function get_master($id)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $role) use ($id) {
            $role->where('role_id', $id);
        })->where('menu_type_id', 3)->orderBy('order', 'asc')->get();
        // Return JSON
        return response()->json($data);
    }

    public function getSidebar($id, $outletId)
    {
        return response()->json(MenuHelper::getSidebar($id, $outletId));
    }

    public function get_report($id)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $role) use ($id) {
            $role->where('role_id', $id);
        })->where('menu_type_id', 4)->orderBy('order', 'asc')->get();
        return response()->json($data);
    }

    public function get_vendorSetting()
    {
        $data = Menu::whereHas('menuXRole', function (Builder $role) {
            $role->where('role_id', 4);
        })->where('menu_type_id', 5)->orderBy('order', 'asc')->get();
        return response()->json($data);
    }

    public function getProductMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_PRODUK)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getInventoryMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_RESEP)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getMembershipMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_MEMBERSHIP)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getSplitPrinterMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_PRODUKSI)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getFinanceMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_KEUANGAN)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getSelfServiceMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_SELF_SERVICE)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getReportMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_LAPORAN)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getOutletMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_OUTLET)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getSettingMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_PENGATURAN)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getBusinessMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_BISNIS)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    public function getSalesMenu(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where([
                ['role_id', $req->role_id],
                ['outlet_id', $req->outlet_id]
            ]);
        })->where('menu_group_id', Constant::$GROUP_PENJUALAN)->orderBy('order')->get();
        // return JSON
        return response()->json($data);
    }

    // Get hint
    public function getHint($id)
    {
        $text = Menu::find($id)->description ?? 'Belum ada Info';
        return response()->json($text, 200);
    }

}
