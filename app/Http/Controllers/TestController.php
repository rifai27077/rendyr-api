<?php

namespace App\Http\Controllers;

use App\Helpers\MenuHelper;
use App\Models\MenuGroup;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index($id)
    {
        $data = MenuGroup::with(['menus' => function ($query) use ($id) {
            MenuHelper::menuEagerLoad($query, $id);
        }])->whereHas('menus', function (Builder $query) use ($id) {
            MenuHelper::menuEagerLoad($query, $id);
        })->get();
        return response()->json($data, 200);
    }

}
