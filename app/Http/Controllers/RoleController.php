<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Models\Role;
use Illuminate\Http\Request;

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
