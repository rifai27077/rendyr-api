<?php

namespace App\Http\Controllers;

use App\Models\Role;

class RoleController extends Controller
{

    private $ownerRoleId;


    // Construktor
    public function __construct()
    {
        $this->ownerRoleId = Role::where('name', 'Owner')->first()->id;
    }


    // Get All Role Data
    public function fetch()
    {
        try {

            // Query Data
            $data = Role::all()->except($this->ownerRoleId);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}