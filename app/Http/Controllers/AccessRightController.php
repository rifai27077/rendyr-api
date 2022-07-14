<?php

namespace App\Http\Controllers;

use App\Helpers\MenuHelper;
use App\Models\Menu;
use App\Models\MenuGroup;
use App\Models\MenuXRole;
use App\Models\OutletMenuAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use stdClass;

class AccessRightController extends Controller
{

    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required',
            'role_id' => 'required',
            'menu_ids' => 'required|array'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'array' => 'Tipe data :attribute tidak sesuai'
        ], [
            'outlet_id' => 'Outlet',
            'role_id' => 'Peran',
            'menu_ids' => 'Data akses'
        ]);
    }

    // datatable
    public function index(Request $req)
    {
        $item = [];
        $menuGroup = MenuGroup::select('id', 'name', 'icon')->whereNotIn('id', [14, 15])->get();
        foreach ($menuGroup as $parent) {
            array_push($item, $parent);
            $parent['is_parent'] = 1;
            $menu = Menu::select('id', 'name', 'menu_group_id', 'menu_type_id')->where([
                ['menu_group_id', $parent->id],
                ['menu_type_id', 2]
            ])->orderBy('order')->get();
            foreach ($menu as $children) {
                $children['is_parent'] = 0;
                array_push($item, $children);
            }
        }
        return DataTables::of($item)
            ->addIndexColumn()
            ->make(true);
    }

    // get by menu x role
    public function getAccessByOutletId($roleId, $outletId)
    {
        $data = MenuHelper::getAccess($roleId, $outletId);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $outletMenuAccess = MenuHelper::getOutletAccessMenu($req->outlet_id);
        if (!$outletMenuAccess)
            return response()->make('', 204);
        $accesses = json_decode($outletMenuAccess->access);
        $arr = [];
        foreach ($accesses as $access) {
            if ($req->role_id != $access->role_id) {
                $obj = new stdClass;
                $obj->menu_id = $access->menu_id;
                $obj->role_id = $access->role_id;
                $obj->is_default = $access->is_default;
                array_push($arr, $obj);
            }
        }
        foreach ($req->menu_ids as $menu) {
            $obj = new stdClass;
            $obj->menu_id = $menu['menu_id'];
            $obj->role_id = $menu['role_id'];
            $obj->is_default = $menu['is_default'];
            array_push($arr, $obj);
        }
        $outletMenuAccess->access = json_encode($arr);
        $outletMenuAccess->save();
        // return response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menerapkan Hak Akses!',
        ]);
    }

    public function delete($menu_id, $role_id, $outlet_id)
    {
        try {
            $data = MenuXRole::where('menu_id', $menu_id)->where('role_id', $role_id)->where('outlet_id', $outlet_id)->first();
            if (!$data) {
                return response()->make('', 204);
            }
            $data->forceDelete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getDefaultRoleAccess(Request $req)
    {
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where('role_id', $req->role_id)->where('outlet_id', 0);
        })->get()->transform(function ($item) use ($req) {
            $item->is_default = MenuXRole::where([
                ['menu_id', $item->id],
                ['role_id', $req->role_id]
            ])->first()->is_default;
            return $item;
        });
        return response()->json($data);
    }
}
