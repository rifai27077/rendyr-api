<?php

namespace App\Helpers;

use App\Models\OrderDetail;
use App\Models\Product;

use App\Models\Outlet;

class ProductHelper
{
    // Outlet Subscription Status
    public static function rated($outlet_id)
    {
        // $response = [];

        $data = OrderDetail::where('outlet_id',$outlet_id)->selectRaw('SUM(quantity) as quantity, product_id')->groupBy('product_id')->orderBy('quantity','DESC')->get();

        foreach ($data as $index => $datas) {
            $product = Product::find($datas['product_id']);
            // var_dump($index);
            
            if($index >= 0 && $index <=2){
                $product->rate = 5;
            }else if($index >= 3 && $index <=9){
                $product->rate = 3;

            }else if($index >= 10 && $index <=14){
                $product->rate = 2;

            }else if($index >= 15 && $index <=19){
                $product->rate = 1;

            }else{
                $product->rate = 0;

            }
            $product->save();
        }
        // Return Response
        // return $response;
    }

}
