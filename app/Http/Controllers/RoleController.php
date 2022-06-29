<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{

    private $ownerRoleId;
    private $outletId;


    // Construktor
    public function __construct()
    {
        $this->ownerRoleId = Role::where('name', 'Owner')->first()->id;
        $this->outletId = Outlet::where('name', 'Vendor Kasair')->first()->id;
    }

    // datatable
    public function index(Request $req)
    {
        try {
            $data = new Role;
            if ($req->excepts) {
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

    // Get All Role Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = Role::where([
                ['id', '!=', 4],
                ['id', '!=', 7]
            ])->get();
            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
