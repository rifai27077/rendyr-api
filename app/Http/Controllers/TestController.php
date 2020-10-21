<?php

namespace App\Http\Controllers;

// use App\Models\Payment;
// use App\Models\Order;
use App\Models\ProductMaterial;
// use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        return ProductMaterial::whereDoesntHave('productXProductMaterial', function(Builder $query){
            $query->where('product_id', '=', 3);
        })->with('inventory')->get();
        // return ProductMaterial::doesntHave('productXProductMaterial')->get();
    }

}