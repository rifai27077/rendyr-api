<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductXProductVariance;
use App\Models\Tables;
use Illuminate\Http\Request;

class SelfServiceController extends Controller
{

    // Fetch Product
    public function fetchProduct(Request $req)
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
            }
            $data = $data->with('productXProductVariances', 'productXProductVariances.productVariance')->orderBy('created_at', 'ASC')->get();
            $data->transform(function (Product $item) {
                $arr = [];
                $isExpired = false;
                $expiredDate = null;
                $manageStock = $item->maintain_stock;
                if ($item->is_bundle == 0) {
                    foreach ($item->productXProductMaterials as $productXProductMaterial) {
                        $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                        array_push($arr, $stock);
                        $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                        if ($currentExpiredDate != null) {
                            $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                            $isExpired = true;
                        }
                    }
                } else if ($item->is_bundle == 1) {
                    foreach ($item->parentProductBundle as $value) {
                        foreach ($value->contentProduct->productXProductMaterials as $productXProductMaterial) {
                            $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                            if ($productXProductMaterial->product->maintain_stock == 1) {
                                array_push($arr, floor($stock / $value->quantity));
                            }
                            $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                            if ($currentExpiredDate != null) {
                                $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                                $isExpired = true;
                            }
                        }
                    }
                }
                if ($item->promo) {
                    if (date('Y-m-d') > date('Y-m-d', strtotime($item->promo->end_date))) {
                        $promoExpired = true;
                        $item->promo->amount = 0;
                    } else {
                        $promoExpired = false;
                    }
                } else $promoExpired = false;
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
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function makeOrder(Request $req)
    {
        try {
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
            $order->total_promo_amount = str_replace(['.', ','], ['', ''], $req->totalPromo);
            $order->final_amount = str_replace(['.', ','], ['', ''], $req->finalTotal);
            $order->membership_discount_amount = 0;
            $order->tax_amount = str_replace(['.', ','], ['', ''], $req->taxAmount);
            $order->coupon_amount = 0;
            $order->workstate_name = 'Simpan';
            $order->order_type_name = 'Self Service';
            $order->order_type_description = '';
            $order->description = '';
            $order->save();
            $table = Tables::find($req->table_id);
            $selectedTable = array('capacity' => 1, 'max_capacity' => $table->capacity, 'table_id' => $req->table_id, 'table_name' => $table->name ?? 'Meja' . $req->table_id);
            $tableArr[] = $selectedTable;
            CashierHelper::storeOrderTable($tableArr, $order->id, 'save', true);
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);
            // Return Success Message
            return response()->json([
                'title' => 'Horree',
                'message' => 'Transaksi kamu sudah tersimpan silahkan tunggu ya!',
                'id' => $order->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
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
