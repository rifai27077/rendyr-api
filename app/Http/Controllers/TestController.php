<?php

namespace App\Http\Controllers;

use App\Models\ProductMaterial;
use App\Models\Product;
use User;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        $data = User::whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', 3);
        })->get();
    }

}