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

        // $paginator = "https://wilayah.id/api/regencies/" . $req->province_id . ".json";
        // $paginator = json_decode(file_get_contents($paginator));
        // $items = $paginator->data;

        // $data =  array_map(function ($item) {
        //     return [
        //         'id' => $item->code,
        //         'name' => $item->name,
        //         'code' => $item->code,
        //         'code_id' => $item->code,
        //     ];
        // }, $items);

        // return response()->json($data);
    }

    public function getProvince()
    {
        $data = Region::select('id', 'parent_id', 'code', 'name')
            ->where('parent_id', 0)
            ->orderBy('name')
            ->get();
        // $paginator = "https://wilayah.id/api/provinces.json";
        // $paginator = json_decode(file_get_contents($paginator));
        // $items = $paginator->data;

        // $data =  array_map(function ($item) {
        //     return [
        //         'id' => $item->code,
        //         'name' => $item->name,
        //         'code' => $item->code,
        //         'code_id' => $item->code,
        //     ];
        // }, $items);

        return response()->json($data);
    }
}
