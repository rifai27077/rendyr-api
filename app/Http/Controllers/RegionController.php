<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{

    public function getCity(Request $req)
    {
        $data = Region::select('id', 'parent_id', 'code', 'name')
            ->where('parent_id', '!=', 0)
            ->orderBy('name');
        if ($req->has('province_id') && $req->province_id != '' && $req->province_id != '0')
            $data = $data->where('parent_id', $req->province_id);
        return response()->json($data->get());
    }

    public function getProvince()
    {
        $data = Region::select('id', 'parent_id', 'code', 'name')
            ->where('parent_id', 0)
            ->orderBy('name')
            ->get();
        return response()->json($data);
    }
}
