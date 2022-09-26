<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Helpers\ProductHelper;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductXProductVariance;
use App\Models\Tables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SelfServiceController extends Controller
{

    // fetch favourite product
    public function fetchFavouriteProduct(Request $req)
    {
        $whereArr = [
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['selling_type_id', 1],
            ['is_sales', 1],
            ['rate', '>=', 3]
        ];
        $data = Product::with('productXProductVariances', 'productXProductVariances.productVariance')
            ->has('productXProductMaterials')
            ->has('productCategory')
            ->where($whereArr);
        $data = $data->orderBy('created_at', 'ASC')->get();
        $data->transform(function (Product $item) {
            return ProductHelper::addAttribute($item);
        });
        return response()->json($data, 200);
    }

    // fetch product category with product
    public function fetchCategoryWithProduct(Request $req)
    {
        $whereArr = [
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['selling_type_id', 1],
            ['is_sales', 1],
        ];
        // category favourite
        if ($req->has('categoryId') && $req->categoryId != '') {
            if ($req->categoryId == 'favourite') {
                array_push($whereArr, ['rate', '>=', 3]);
            }
            if ($req->categoryId != 'all' && $req->categoryId != 'favourite') {
                array_push($whereArr, ['product_category_id', $req->categoryId]);
            }
        }
        $data = ProductCategory::with(['products' => function ($query) use ($whereArr) {
            $query->with('productXProductVariances', 'productXProductVariances.productVariance')
                ->has('productXProductMaterials')
                ->has('productCategory')
                ->where($whereArr);
        }])->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        $data = $data->orderBy('created_at', 'ASC')->get();
        $data->transform(function (ProductCategory $item) {
            $arr = [];
            foreach ($item->products as $product) {
                array_push($arr, ProductHelper::addAttribute($product));
            }
            $item->products = $arr;
            return $item;
        });
        return response()->json($data, 200);
    }

    // fetch product
    public function fetchProduct(Request $req)
    {
        $whereArr = [
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['selling_type_id', 1],
            ['is_sales', 1],
        ];
        // category favourite
        if ($req->has('categoryId') && $req->categoryId != '') {
            if ($req->categoryId == 'favourite') {
                array_push($whereArr, ['rate', '>=', 3]);
            }
            if ($req->categoryId != 'all' && $req->categoryId != 'favourite') {
                array_push($whereArr, ['product_category_id', $req->categoryId]);
            }
        }
        $data = Product::with('productXProductVariances', 'productXProductVariances.productVariance')
            ->has('productXProductMaterials')
            ->has('productCategory')
            ->where($whereArr);
        // search
        if ($req->has('search') && $req->search != "") {
            $data->where([
                ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['is_sales', 1],
                ['selling_type_id', 1],
                ['name', 'like', "%$req->search%"]
            ])->orWhere([
                ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['is_sales', 1],
                ['selling_type_id', 1],
                ['code', 'like', "%$req->search%"]
            ]);
        }
        $data = $data->orderBy('created_at', 'ASC')->get();
        $data->transform(function (Product $item) {
            return ProductHelper::addAttribute($item);
        });
        return response()->json($data, 200);
    }

    public function makeOrder(Request $req)
    {
        return DB::transaction(function () use ($req) {
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = 2;
            $order->customer_id = 1;
            $order->coupon_id = 1;
            $order->workstate_id = 1;
            $order->order_type_id = 1;
            $order->code = CashierHelper::generateCode($req);
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->customer_type_name = 'Non Pelanggan';
            $order->customer_name = $req->customer_name;
            $order->coupon_name = 'Tanpa Kupon';
            $order->total_amount = str_replace(['.', ','], ['', ''], $req->total);
            $order->total_promo_amount = str_replace(['.', ','], ['', ''], $req->total_promo);
            $order->final_amount = str_replace(['.', ','], ['', ''], $req->final_total);
            $order->membership_discount_amount = 0;
            $order->tax_amount = str_replace(['.', ','], ['', ''], $req->tax_amount);
            $order->coupon_amount = 0;
            $order->workstate_name = 'Simpan';
            $order->order_type_name = 'Self Service';
            $order->order_type_description = '';
            $order->description = '';
            $order->save();
            $table = null;
            if ($req->table_id != 'takeaway')
                $table = Tables::find($req->table_id);
            if ($table) {
                $tableArr = [];
                array_push($tableArr, array(
                    'capacity' => 1,
                    'max_capacity' => $table->capacity,
                    'table_id' => $req->table_id,
                    'table_name' => $table->name ?? 'Meja' . $req->table_id
                ));
                CashierHelper::storeOrderTable($tableArr, $order->id, 'save', true);
            }
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);
            // response
            return response()->json([
                'title' => 'Horree',
                'message' => 'Transaksi kamu sudah tersimpan silahkan tunggu ya!',
                'id' => $order->id
            ]);
        });
    }

    public function getProductVarian(Request $req, $product_id)
    {
        try {
            $data = ProductXProductVariance::where([
                ['product_id', $product_id],
            ])->with('productVariance')->get();
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
    
}
