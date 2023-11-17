<?php

namespace App\Http\Controllers;

use App\Models\Region;

class RegionController extends Controller
{

    public function getCity()
    {
        $data = Region::select('id', 'parent_id', 'code', 'name')
            ->where('parent_id', '!=', 0)
            ->get();
        return response()->json($data);
    }

    public function getProvince()
    {
        $data = Region::select('id', 'parent_id', 'code', 'name')
            ->where('parent_id', 0)
            ->get();
        return response()->json($data);
    }
}
