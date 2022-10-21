<?php

namespace App\Http\Controllers;

use App\Models\PickupItemType;
use Illuminate\Http\Request;

class PickupItemTypeController extends Controller
{

    // fetch
    public function fetch(Request $req)
    {
        $data = PickupItemType::all();
        return response()->json($data);
    }

    // fetch id, name only
    public function fetchName(Request $req)
    {
        $data = PickupItemType::select('id', 'name')->get();
        return response()->json($data);
    }

}
