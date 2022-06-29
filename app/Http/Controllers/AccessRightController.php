<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Helpers\MenuHelper;
use App\Models\Menu;
use App\Models\MenuGroup;
use App\Models\MenuXRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class AccessRightController extends Controller
{

    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required',
            'role_id' => 'required',
            'menu_id' => 'required'
        ]);
    }

    // datatable
    public function index(Request $req)
    {
        try {
            $data = MenuGroup::all();
            $item = [];
            $menuGroup = MenuGroup::all();
            foreach ($menuGroup as $parent) {
                array_push($item, $parent);
                $parent['is_parent'] = 1;
                $menu = Menu::where('menu_group_id', $parent->id)->get();
                foreach ($menu as $children) {
                    $children['is_parent'] = 0;
                    array_push($item, $children);
                }
            }
            return DataTables::of($item)
                ->addIndexColumn()
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Data
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $data = new MenuXRole();
            $data->menu_id = $req->menu_id;
            $data->role_id = $req->role_id;
            $data->outlet_id = $req->outlet_id;
            $data->save();
            // return response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getByMenuXRole(Request $req)
    {
        try {

            // Query Data
            $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
                $query->where('outlet_id', $req->outlet_id)->where('role_id', $req->role_id);
            })->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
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
        // Query Data
        $data = Menu::whereHas('menuXRole', function (Builder $query) use ($req) {
            $query->where('role_id', $req->role_id)->where('outlet_id', 0);
        })->get()->transform(function ($item) use ($req) {
            $item->is_default = MenuXRole::where([
                ['menu_id', $item->id],
                ['role_id', $req->role_id]
            ])->first()->is_default;
            return $item;
        });
        // Return JSON
        return response()->json($data);
    }

}
