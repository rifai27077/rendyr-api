<?php

namespace App\Http\Controllers;

use App\Helpers\MenuHelper;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{

    public function getSidebar(Request $req, $roleId, $outletId)
    {
        $data = MenuHelper::getSidebar($roleId, $outletId, null, $req->has('mode_id') ? $req->mode_id : null);
        if (!$data) {
            return response()->make('', 204);
        }
        return response()->json($data);
    }

    public function getByMenuGroupId($roleId, $outletId, $menuGroupId)
    {
        $data = MenuHelper::getSidebar($roleId, $outletId, $menuGroupId);
        if (!$data) {
            return response()->make('', 204);
        }
        return response()->json($data);
    }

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

    // get menu hint
    public function getHint($id)
    {
        $hint = Menu::select('description')->find($id)->description ?? 'Belum ada Info';
        return response()->json(['hint' => $hint], 200);
    }

}
