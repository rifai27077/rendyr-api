<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Models\Customer;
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
            ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['products.selling_type_id', 1],
            ['products.is_sales', 1],
            ['products.rate', '>=', 3]
        ];
        $data = new Product;
        $data = $data->selectImportant()
            ->with(
                'promo:id,name,is_percent,amount,end_date',
                'productXProductMaterials:id,product_id,product_material_id,quantity,total_unit_price',
                'productXProductVariances:id,product_id,product_variance_id,additional_price',
                'productXProductVariances.productVariance:id,name,description'
            )
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->join('product_x_product_material', 'products.id', '=', 'product_x_product_material.product_id')
            ->where($whereArr)
            ->whereNull('product_categories.deleted_at')
            ->whereNull('product_x_product_material.deleted_at')
            ->groupBy('products.id')
            ->orderBy('products.created_at', 'ASC')
            ->get();
        return response()->json($data, 200);
    }

    // fetch categories
    public function fetchProductCategory(Request $req)
    {
        $data = ProductCategory::select('product_categories.id', 'product_categories.name', 'product_categories.description')
            ->join('products', 'product_categories.id', '=', 'products.product_category_id')
            ->whereNull('products.deleted_at')
            ->where('product_categories.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->groupBy('product_categories.id')
            ->get();
        return response()->json($data);
    }

    // fetch product category with product
    public function fetchCategoryWithProduct(Request $req)
    {
        $whereArr = [
            ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['products.selling_type_id', 1],
            ['products.is_sales', 1],
        ];
        // filter category
        if ($req->has('categoryId') && $req->categoryId != '') {
            if ($req->categoryId == 'favourite') {
                array_push($whereArr, ['products.rate', '>=', 3]);
            }
            if ($req->categoryId != 'all' && $req->categoryId != 'favourite') {
                array_push($whereArr, ['products.product_category_id', $req->categoryId]);
            }
        }
        $data = ProductCategory::select('product_categories.id', 'product_categories.name', 'product_categories.description')
            ->with(['products' => function ($query) use ($whereArr) {
                $query->with(
                    'promo:id,name,is_percent,amount,end_date',
                    'productXProductMaterials:id,product_id,product_material_id,quantity,total_unit_price',
                    'productXProductVariances:id,product_id,product_variance_id,additional_price',
                    'productXProductVariances.productVariance:id,name,description'
                )
                    ->where($whereArr)
                    ->getModel()
                    ->selectImportant()
                    ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
                    ->join('product_x_product_material', 'products.id', '=', 'product_x_product_material.product_id')
                    ->whereNull('product_categories.deleted_at')
                    ->whereNull('product_x_product_material.deleted_at')
                    ->groupBy('products.id');
            }])
            ->join('products', 'product_categories.id', '=', 'products.product_category_id')
            ->whereNull('products.deleted_at')
            ->where('product_categories.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->orderBy('product_categories.created_at', 'ASC')
            ->groupBy('product_categories.id')
            ->get();
        return response()->json($data, 200);
    }

    // fetch product
    public function fetchProduct(Request $req)
    {
        $whereArr = [
            ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['products.selling_type_id', 1],
            ['products.is_sales', 1],
        ];
        // filter category
        if ($req->has('categoryId') && $req->categoryId != '') {
            if ($req->categoryId == 'favourite') {
                array_push($whereArr, ['products.rate', '>=', 3]);
            }
            if ($req->categoryId != 'all' && $req->categoryId != 'favourite') {
                array_push($whereArr, ['products.product_category_id', $req->categoryId]);
            }
        }
        $data = new Product;
        $data = $data->selectImportant()
            ->with(
                'promo:id,name,is_percent,amount,end_date',
                'productXProductMaterials:id,product_id,product_material_id,quantity,total_unit_price',
                'productXProductVariances:id,product_id,product_variance_id,additional_price',
                'productXProductVariances.productVariance:id,name,description'
            )
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->join('product_x_product_material', 'products.id', '=', 'product_x_product_material.product_id')
            ->whereNull('product_categories.deleted_at')
            ->whereNull('product_x_product_material.deleted_at')
            ->where($whereArr);
        // search
        if ($req->has('search') && $req->search != "") {
            $data->where([
                ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['products.is_sales', 1],
                ['products.selling_type_id', 1],
                ['products.name', 'like', "%$req->search%"]
            ])->orWhere([
                ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['products.is_sales', 1],
                ['products.selling_type_id', 1],
                ['products.code', 'like', "%$req->search%"]
            ]);
        }
        $data = $data->orderBy('products.created_at', 'ASC')->get();
        return response()->json($data, 200);
    }

    public function makeOrder(Request $req)
    {
        return DB::transaction(function () use ($req) {
            $customer = Customer::where([
                ['outlet_id', $req->outlet_id],
                ['name', $req->customer_name],
                ['phone', $req->customer_phone],
            ])->first();
            if (!$customer) {
                $customer = new Customer;
                $customer->outlet_id = $req->outlet_id;
                $customer->name = $req->customer_name;
                $customer->phone = $req->customer_phone;
                $customer->save();
            }
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_id = $customer != null ? $customer->id : 1;
            $order->coupon_id = 1;
            $order->workstate_id = 1;
            $order->order_type_id = 1;
            $order->code = CashierHelper::generateCode($req);
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->customer_type_name = '';
            $order->customer_name = $customer != null ? $customer->name : $req->customer_name;
            $order->coupon_name = 'Tanpa Kupon';
            $order->total_amount = str_replace(['.', ','], ['', ''], $req->total);
            $order->total_promo_amount = str_replace(['.', ','], ['', ''], $req->total_promo);
            $order->final_amount = str_replace(['.', ','], ['', ''], $req->final_total);
            $order->final_amount_after_quote = $order->final_amount;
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
                $tableArr = [
                    array(
                        'capacity' => 1,
                        'max_capacity' => $table->capacity,
                        'table_id' => $req->table_id,
                        'table_name' => $table->name ?? 'Meja' . $req->table_id
                    )
                ];
                CashierHelper::storeOrderTable($tableArr, $order->id, $order->outlet_id, 'save', true);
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
