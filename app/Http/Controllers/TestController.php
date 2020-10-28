<?php

namespace App\Http\Controllers;

use App\Models\ProductMaterial;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        // return ProductMaterial::whereDoesntHave('productXProductMaterial', function(Builder $query){
        //     $query->where('product_id', 2);
        // })->with('inventory')->get();


        return Product::whereHas('productXProductMaterials', function(Builder $query) {
            $query->where('is_default', 1);
        })->where('is_sales', 1)->where('selling_type_id', 1)->with('productImage', 'productCategory', 'promo', 'productXProductMaterials.productMaterial')->get();


        // $data = ProductMaterial::whereDoesntHave('productXProductMaterial', function(Builder $query) use($req) {
        //     $query->where('product_id', '=', $req->id);
        // })->get();
    }

}