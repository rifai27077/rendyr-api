<?php

namespace App\Http\Controllers;

use App\Models\MembershipType;

class MembershipTypeController extends Controller
{

    // fetch
    public function fetch()
    {
        $data = MembershipType::all();
        return response()->json($data);
    }

}
