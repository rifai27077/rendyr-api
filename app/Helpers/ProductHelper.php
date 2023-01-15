<?php

namespace App\Helpers;

use App\Models\OrderDetail;
use App\Models\Product;

class ProductHelper
{

    // product rate
    public static function rated($outlet_id)
    {
        $data = OrderDetail::where('outlet_id', $outlet_id)->selectRaw('SUM(quantity) as quantity, product_id')->groupBy('product_id')->orderBy('quantity', 'DESC')->get();
        foreach ($data as $index => $datas) {
            $product = Product::find($datas['product_id']);
            if ($product) {
                if ($index >= 0 && $index <= 2) {
                    $product->rate = 5;
                } else if ($index >= 3 && $index <= 9) {
                    $product->rate = 3;
                } else if ($index >= 10 && $index <= 14) {
                    $product->rate = 2;
                } else if ($index >= 15 && $index <= 19) {
                    $product->rate = 1;
                }
                $product->save();
            }
        }
    }

    // count product stock
    public static function getStock(Product $data = null, $productId = null)
    {
        if (!$data && !$productId)
            return 0;
        if (!$data) $data = Product::find($productId);
        if (!$data) return 0;
        $arr = [];
        $manageStock = $data->maintain_stock;
        if ($data->is_bundle == 0) {
            foreach ($data->productXProductMaterials as $productXProductMaterial) {
                $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                array_push($arr, $stock);
            }
        } else if ($data->is_bundle == 1) {
            foreach ($data->parentProductBundle as $value) {
                foreach ($value->contentProduct->productXProductMaterials as $productXProductMaterial) {
                    $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                    if ($productXProductMaterial->product->maintain_stock == 1) {
                        array_push($arr, floor($stock / $value->quantity));
                    }
                }
            }
        }
        if ($manageStock) {
            if (count($arr) != 0) {
                return min($arr);
            }
            return -1;
        } else {
            // return 'Tanpa Stok';
            return 0;
        }
    }

    // get expired
    public static function getExpired(Product $data)
    {
        $expiredDate = null;
        if ($data->is_bundle == 0) {
            foreach ($data->productXProductMaterials as $productXProductMaterial) {
                $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                if ($currentExpiredDate != null) {
                    $expiredDate = round((strtotime(date('Y-m-d', strtotime($currentExpiredDate))) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                } else {
                    $expiredDate = '';
                }
            }
        } else if ($data->is_bundle == 1) {
            foreach ($data->parentProductBundle as $value) {
                foreach ($value->contentProduct->productXProductMaterials as $productXProductMaterial) {
                    $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                    if ($currentExpiredDate != null) {
                        $expiredDate = round((strtotime(date('Y-m-d', strtotime($currentExpiredDate))) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                    } else {
                        $expiredDate = '';
                    }
                }
            }
        }
        return $expiredDate;
    }

    // check is product expired
    public static function isExpired(Product $data)
    {
        $isExpired = false;
        if ($data->is_bundle == 0) {
            foreach ($data->productXProductMaterials as $productXProductMaterial) {
                $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                if ($currentExpiredDate != null) {
                    $isExpired = true;
                }
            }
        } else if ($data->is_bundle == 1) {
            foreach ($data->parentProductBundle as $value) {
                foreach ($value->contentProduct->productXProductMaterials as $productXProductMaterial) {
                    $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                    if ($currentExpiredDate != null) {
                        $isExpired = true;
                    }
                }
            }
        }
        return $isExpired;
    }

    // complete custom attribute product
    public static function addAttribute(Product $item, $removeProductXProductMaterials = true)
    {
        $arr = [];
        $isExpired = false;
        $expiredDate = null;
        $manageStock = $item->maintain_stock;
        if ($item->is_bundle == 0) {
            foreach ($item->productXProductMaterials as $productXProductMaterial) {
                if ($item->is_retail == 1) {
                    $invQuantity = $productXProductMaterial->productMaterial->inventory->quantity;
                    if (fmod($invQuantity, 1) == 0.00) {
                        array_push($arr, intval($invQuantity));
                    } else {
                        array_push($arr, number_format($productXProductMaterial->productMaterial->inventory->quantity, 2));
                    }
                } else {
                    $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                    array_push($arr, $stock);
                }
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
                        array_push($arr, $stock);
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
        $item['has_commission'] = $item->commissionXProducts()->count() == 0 ? 0 : 1;
        if ($manageStock) {
            $item['stock'] = min($arr);
        }
        if ($removeProductXProductMaterials) {
            return collect($item)->forget('product_x_product_materials');
        } else {
            return collect($item);
        }
    }

    // make folder temp is not available at server
    public static function makeDir($path)
    {
        return is_dir($path) || mkdir($path);
    }

}
