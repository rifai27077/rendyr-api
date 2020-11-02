<?php

namespace App\Http\Controllers;

use App\Models\ProductMaterial;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        return ProductMaterial::whereDoesntHave('productXProductMaterial', function(Builder $query) {
            $query->where('product_id', 1);
        })->with('inventory')->get();
    }

}