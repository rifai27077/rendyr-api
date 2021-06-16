<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ExampleController extends Controller
{

    public function fetch(Request $req)
    {
        try {
            $data = Product::has('productXProductMaterials')->has('productCategory')->where([
                ['outlet_id', $req->outlet_id],
                ['selling_type_id', 1],
                ['is_sales', 1]
            ]);
            // Filter Category
            if ($req->categoryId != null && $req->categoryId != 'all') {
                $data->where('product_category_id', $req->categoryId);
            }
            // Search
            if ($req->search != null) {
                $data->where([
                    ['outlet_id', $req->outlet_id],
                    ['is_sales', 1],
                    ['selling_type_id', 1],
                    ['name', 'like', "%$req->search%"]
                ])->orWhere([
                    ['outlet_id', $req->outlet_id],
                    ['is_sales', 1],
                    ['selling_type_id', 1],
                    ['code', 'like', "%$req->search%"]
                ]);
                $data = $data->with('promo:id,amount,is_percent,end_date')->with('productXProductVariances')->orderBy('created_at', 'ASC')->get();
                $data->transform(function ($item) {
                    $arr = [];
                    $isExpired = false;
                    $expiredDate = null;
                    $manageStock = $item->maintain_stock;
                    foreach ($item->productXProductMaterials as $productXProductMaterial) {
                        $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                        array_push($arr, $stock);
                        $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                        if ($currentExpiredDate != null) {
                            $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                            $isExpired = true;
                        }
                    }
                    if ($item->promo) {
                        if (date('Y-m-d') > date('Y-m-d', strtotime($item->promo->end_date))) {
                            $promoExpired = true;
                            $item->promo->amount = 0;
                        } else {
                            $promoExpired = false;
                        }
                    }
                    $item['is_promo_expired'] = $promoExpired;
                    $item['is_expired'] = $isExpired;
                    $item['manage_stock'] = $manageStock;
                    $item['expired_date'] = round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                    if ($manageStock) {
                        $item['stock'] = min($arr);
                    }
                    return $item;
                });
                return response()->json($data, 200);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
