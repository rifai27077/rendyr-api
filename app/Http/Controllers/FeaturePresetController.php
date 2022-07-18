<?php

namespace App\Http\Controllers;

use App\Models\FeaturePreset;
use App\Models\MenuGroup;

class FeaturePresetController extends Controller
{

    public function fetch()
    {
        $data = FeaturePreset::all()->transform(function ($item) {
            $arr = [];
            $menuGroupIds = json_decode($item->content);
            foreach ($menuGroupIds as $value) {
                array_push($arr, $value->menu_group_id);
            }
            $item->content = MenuGroup::whereIn('id', $arr)->get();
            return $item;
        });
        return response()->json($data);
    }

    public function getById($id)
    {
        $data = FeaturePreset::find($id);
        return response()->json($data);
    }

}
