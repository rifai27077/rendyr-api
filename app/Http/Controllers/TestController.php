<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use App\Models\Outlet;
use App\Models\CustomerType;
use App\Models\Product;

class TestController extends Controller
{

    public function index()
    {
        return 'API TEST';
    }

    public function testing3()
    {
    }

    public function testing()
    {
        $arr = [];
        $outlets = Outlet::select('id', 'name', 'description')->get();
        foreach ($outlets as $outlet) {
            $productCategories = ProductCategory::select('id', 'name', 'description')->where('outlet_id', $outlet->id)->get();
            $customerTypes = CustomerType::select('id', 'name', 'description')->where('outlet_id', $outlet->id)->get();
            $products = Product::select('id', 'name', 'description')->where('outlet_id', $outlet->id)->get();
            $i = 0;
            while ($i <= (count($outlets) + count($productCategories) + count($products) + count($customerTypes))) {
                if ($i < count($outlets) || $i < count($productCategories) || $i < count($products) || $i < count($customerTypes)) {
                    array_push($arr, [
                        'id' => $i < count($outlets) ? $outlets[$i]->id : '',
                        'name' => $i < count($outlets) ? $outlets[$i]->name : '',
                        'description' => $i < count($outlets) ? $outlets[$i]->description : '',
                        'product_category' => $i < count($productCategories) ? $productCategories[$i]->name : '',
                        'product' => $i < count($products) ? $products[$i]->name : '',
                        'customer_types' => $i < count($customerTypes) ? $customerTypes[$i]->name : ''
                    ]);
                }
                $i++;
            }
        }
        return $arr;
    }

    public function testing2()
    {
        $arr = [];
        $outletIds = Outlet::select('id')->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            $outlets = Outlet::select('id', 'name', 'description')->where('id', $outletId)->get();
            $productCategories = ProductCategory::select('id', 'name', 'description')->where('outlet_id', $outletId)->get();
            $customerTypes = CustomerType::select('id', 'name', 'description')->where('outlet_id', $outletId)->get();
            $products = Product::select('id', 'name', 'description')->where('outlet_id', $outletId)->get();
            $i = 0;
            while ($i <= (count($outlets) + count($productCategories) + count($products) + count($customerTypes))) {
                if ($i < count($outlets) || $i < count($productCategories) || $i < count($products) || $i < count($customerTypes)) {
                    array_push($arr, [
                        'id' => $i < count($outlets) ? $outlets[$i]->id : '',
                        'name' => $i < count($outlets) ? $outlets[$i]->name : '',
                        'description' => $i < count($outlets) ? $outlets[$i]->description : '',
                        'product_category' => $i < count($productCategories) ? $productCategories[$i]->name : '',
                        'product' => $i < count($products) ? $products[$i]->name : '',
                        'customer_types' => $i < count($customerTypes) ? $customerTypes[$i]->name : ''
                    ]);
                }
                $i++;
            }
        }
        return $arr;
    }

}
