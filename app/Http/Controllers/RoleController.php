<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        try {
            $data = new Role;
            if ($req->has('excepts') && $req->excepts != '') {
                $data = $data->whereNotIn('id', $req->excepts);
            }
            $data = $data->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Role::where([
            ['id', '!=', 4],
            ['id', '!=', 7]
        ])->get();
        return response()->json($data);
    }

}
