<?php

namespace App\Helpers;

use App\Imports\ProductsImportValidator;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductMaterialUnit;
use App\Models\ProductStockMovement;
use App\Models\ProductXProductMaterial;
use App\Rules\ProductCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\HeadingRowImport;

class ProductHelper
{

    public static function rated($outlet_id)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime('-3 months'));
        $endDate = date('Y-m-d 23:59:59');
        
        $data = OrderDetail::with('product')
            ->where('outlet_id', $outlet_id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('SUM(quantity) as quantity, product_id')
            ->groupBy('product_id')
            ->orderBy('quantity', 'DESC')
            ->limit(20) // We only give rate to top 20 products
            ->get();
   
        foreach ($data as $index => $value) {
            $product = $value->product;
            if ($product) {
                $newRate = $product->rate;
                if ($index >= 0 && $index <= 2) {
                    $newRate = 5;
                } else if ($index >= 3 && $index <= 9) {
                    $newRate = 3;
                } else if ($index >= 10 && $index <= 14) {
                    $newRate = 2;
                } else if ($index >= 15 && $index <= 19) {
                    $newRate = 1;
                }
                
                // Only save if the rate actually changed to avoid unnecessary DB queries
                if ($product->rate != $newRate) {
                    $product->rate = $newRate;
                    $product->save();
                }
            }
        }
    }

    // count product stock
    public static function getStock(Product $data = null, $productId = null)
    {
        if (!$data && !$productId) return 0;

        if (!$data) {
            $data = Product::with([
                'productXProductMaterials' => function ($q) {
                    $q->withTrashed()
                        ->with([
                            'productMaterial.inventory',
                        ])
                        ->orderBy('id', 'asc');
                }
            ])->find($productId);
        }

        if (!$data) return 0;

        // Produk biasa
        if ($data->is_bundle == 0) {

            if ($data->maintain_stock != 1) return 0;

            // 1️⃣ Produk retail → ambil stok bahan tunggal
            if ($data->is_retail == 1) {
                $pxpm = $data->productXProductMaterials->first();
                // return optional(optional($pxpm->productMaterial)->inventory)->quantity ?? 0;
                $qty = optional(optional(optional($pxpm)->productMaterial)->inventory)->quantity ?? 0;

                return is_numeric($qty) ? (float) $qty : 0;
            }

            // 2️⃣ Produk resep manual → ambil stok bahan utama
            if ($data->is_retail == 0 && $data->is_automatic_stock == 0) {
                $pxpm = $data->mainProductMaterial;
                // return optional(optional($pxpm->productMaterial)->inventory)->quantity ?? 0;
                $qty = optional(optional(optional($pxpm)->productMaterial)->inventory)->quantity ?? 0;

                return is_numeric($qty) ? (float) $qty : 0;
            }

            // 3️⃣ Produk resep otomatis → hitung dari semua bahan
            if ($data->is_retail == 0 && $data->is_automatic_stock == 1) {
                $availableStocks = [];

                foreach ($data->productXProductMaterials ?? [] as $pxpm) {
                    $requiredQty = $pxpm->quantity ?: 0;
                    if ($requiredQty <= 0) continue;

                    // $productMaterial = $pxpm->productMaterial;
                    $productMaterial = optional($pxpm)->productMaterial;
                    if (!$productMaterial) continue;

                    // Ambil unit konversi
                    $pmu = ProductMaterialUnit::where('id', $pxpm->product_material_unit_id)->first();

                    $inventoryQty = optional($productMaterial->inventory)->quantity ?? 0;

                    // Konversi stok ke satuan resep
                    $availableInRecipeUnit = $inventoryQty;
                    if ($pmu) {
                        $convVal = $pmu->conversion_value ?: 1;
                        if ($pmu->is_smaller == 1) {
                            $availableInRecipeUnit = $inventoryQty * $convVal;
                        } else {
                            $availableInRecipeUnit = $inventoryQty / $convVal;
                        }
                    }

                    // Bahan yang sudah dialokasikan ke produk manual
                    $allocatedManual = ProductStockMovement::where('product_id', $productMaterial->id)
                        ->where('type', 'consume_material')
                        ->whereHas('product', function ($q) {
                            $q->where('is_automatic_stock', 0); // produk manual
                        })
                        ->sum('quantity');

                    // Bahan yang sudah dialokasikan ke produk otomatis lain
                    $allocatedAuto = ProductStockMovement::where('product_id', $productMaterial->id)
                        ->where('type', 'consume_material')
                        ->whereHas('product', function ($q) use ($data) {
                            $q->where('is_automatic_stock', 1)
                                ->where('id', '!=', $data->id);
                        })
                        ->sum('quantity');

                    // Stok efektif
                    $effectiveQty = max($availableInRecipeUnit - ($allocatedManual + $allocatedAuto), 0);

                    // Jumlah produk yang bisa dibuat dari bahan ini
                    $canProduce = floor($effectiveQty / $requiredQty);

                    $availableStocks[] = $canProduce;
                }

                return count($availableStocks) > 0 ? min($availableStocks) : 0;
            }
        } elseif ($data->is_bundle == 1) {
            // Produk bundle
            $arr = [];
            foreach ($data->parentProductBundle ?? [] as $value) {
                foreach ($value->contentProduct->productXProductMaterials ?? [] as $pxpm) {
                    // $invQuantity = optional(optional($pxpm->productMaterial)->inventory)->quantity ?? 0;
                    $invQuantity = optional(optional(optional($pxpm)->productMaterial)->inventory)->quantity ?? 0;

                    $stock = floor($invQuantity / ($pxpm->quantity ?: 1));
                    if ($pxpm->product->maintain_stock == 1) {
                        $arr[] = floor($stock / ($value->quantity ?: 1));
                    }
                }
            }

            return ($data->maintain_stock == 1 && count($arr) > 0)
                ? min($arr)
                : 0;
        }

        return 0;
    }

    // public static function getStock(Product $data = null, $productId = null)
    // {
    //     if (!$data && !$productId)
    //         return 0;

    //     if (!$data)
    //         $data = Product::find($productId);

    //     // FIX penting: Kalau setelah find tetap null → return 0
    //     if (!$data) {
    //         return 0;
    //     }

    //     $arr = [];

    //     if ($data->is_bundle == 0) {
    //         foreach ($data->productXProductMaterials ?? [] as $productXProductMaterial) {
    //             $invQuantity = optional(optional($productXProductMaterial->productMaterial)->inventory)->quantity ?? 0;

    //             if ($data->is_retail == 1) {
    //                 if (fmod($invQuantity, 1) == 0.00) {
    //                     array_push($arr, intval($invQuantity));
    //                 } else {
    //                     array_push($arr, number_format($invQuantity, 2));
    //                 }
    //             } else {
    //                 $stock = floor($invQuantity / ($productXProductMaterial->quantity ?: 1));
    //                 array_push($arr, $stock);
    //             }
    //         }
    //     } elseif ($data->is_bundle == 1) {
    //         foreach ($data->parentProductBundle ?? [] as $value) {
    //             foreach ($value->contentProduct->productXProductMaterials ?? [] as $productXProductMaterial) {
    //                 $invQuantity = optional(optional($productXProductMaterial->productMaterial)->inventory)->quantity ?? 0;
    //                 $stock = floor($invQuantity / ($productXProductMaterial->quantity ?: 1));
    //                 if ($productXProductMaterial->product->maintain_stock == 1) {
    //                     array_push($arr, floor($stock / ($value->quantity ?: 1)));
    //                 }
    //             }
    //         }
    //     }

    //     if ($data->maintain_stock == 1) {
    //         return count($arr) > 0 ? min($arr) : 0;
    //     }

    //     return 0;
    // }


    /**
     * Format angka agar tampil rapi, contoh:
     * 69.000000 → "69"
     * 69.500000 → "69,5"
     */
    protected static function formatQty($value)
    {
        if ($value === null) return 0;
        $num = floatval($value);

        // Kalau bulat, tampilkan tanpa desimal
        if (fmod($num, 1) == 0.0) {
            return number_format($num, 0, ',', '.');
        }

        // Kalau ada desimal, tampilkan 1 angka di belakang koma
        // return number_format($num, 1, ',', '.');
        // return $num;
        return $value;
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
        // $arr = [];
        // $isExpired = false;
        // $expiredDate = null;        
        // if ($item->is_bundle == 0) {
        //     foreach ($item->productXProductMaterials as $productXProductMaterial) {                
        //         $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
        //         if ($currentExpiredDate != null) {
        //             $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
        //             $isExpired = true;
        //         }
        //     }
        // } else if ($item->is_bundle == 1) {
        //     foreach ($item->parentProductBundle as $value) {
        //         foreach ($value->contentProduct->productXProductMaterials as $productXProductMaterial) {                    
        //             $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
        //             if ($currentExpiredDate != null) {
        //                 $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
        //                 $isExpired = true;
        //             }
        //         }
        //     }
        // }
        // if ($item->promo) {
        //     if (date('Y-m-d') > date('Y-m-d', strtotime($item->promo->end_date))) {
        //         $promoExpired = true;
        //         $item->promo->amount = 0;
        //     } else {
        //         $promoExpired = false;
        //     }
        // } else $promoExpired = false;
        // $item['is_promo_expired'] = $promoExpired;
        // $item['is_expired'] = $isExpired;
        // $item['manage_stock'] = $item->maintain_stock;;
        // $item['expired_date'] = round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
        // $item['has_commission'] = $item->commissionXProducts()->count() == 0 ? 0 : 1;        
        // if ($removeProductXProductMaterials) {
        //     return collect($item)->forget('product_x_product_materials');
        // } else {
        //     return collect($item);
        // }
    }

    // validate excel file
    public static function validateExcel(Request $req)
    {
        $errors = [];
        $rows = [];
        $file = $req->file('file');
        $headingRow = (new HeadingRowImport)->toArray($file)[0][0];
        if (
            !in_array("nama", $headingRow)
            && !in_array("harga_jual", $headingRow)
            && !in_array("kategori", $headingRow)
            && !in_array("satuan", $headingRow)
        )
            $errors = ['heading' => 'Heading table tidak terdeteksi dibaris pertama, harap periksa kembali file excel anda'];
        else {
            $messages = [];
            $rows = (new ProductsImportValidator)->toArray($file)[0];
            $rows = array_map(function ($row) {
                return array_map(function ($value) {
                    return strtolower(trim($value));
                }, $row);
            }, $rows);
            foreach ($rows as $key => $val) {
                $position = $key + 2;
                $messages["$key.nama.required"] = "Kolom nama tidak ditemukan di baris $position";
                $messages["$key.hpp.required"] = "Kolom hpp tidak ditemukan di baris $position";
                $messages["$key.harga_jual.required"] = "Kolom harga jual tidak ditemukan di baris $position";
                $messages["$key.kategori.required"] = "Kolom kategori tidak ditemukan di baris $position";
                $messages["$key.satuan.required"] = "Kolom satuan tidak ditemukan di baris $position";
                if (array_key_exists('barcode', $val))
                    $messages["$key.barcode.distinct"] = "Kolom barcode '" . $val['barcode'] . "' sudah dipakai, harap periksa kembali baris $position";
            }
            $validator = Validator::make($rows, [
                '*.nama' => 'required',
                '*.harga_jual' => 'required',
                '*.hpp' => 'required',
                '*.barcode' => ['nullable', 'distinct:strict', new ProductCode($req->outlet_id)],
                '*.kategori' => 'required',
                '*.satuan' => 'required'
            ], $messages);
            if ($validator->fails()) {
                $errors = $validator->errors()->toArray();
                $errors = array_map(function ($key, $value) {
                    $newKey = preg_replace('/^\d+\./', '', $key);
                    return [$newKey => $value];
                }, array_keys($errors), $errors);
                $errors = array_merge(...$errors);
            }
        }
        return [
            'rows' => $rows,
            'errors' => $errors
        ];
    }

    // validate excel update file
    public static function validateUpdateExcel(Request $req)
    {
        $errors = [];
        $rows = [];
        $file = $req->file('file');
        $headingRow = (new HeadingRowImport)->toArray($file)[0][0];
        if (
            !in_array("nama", $headingRow)
            && !in_array("harga_jual", $headingRow)
            && !in_array("kategori", $headingRow)
            && !in_array("satuan", $headingRow)
            && !in_array("id", $headingRow)
        )
            $errors = ['heading' => 'Heading table tidak terdeteksi dibaris pertama, harap periksa kembali file excel anda'];
        else {
            $messages = [];
            $rows = (new ProductsImportValidator)->toArray($file)[0];
            $rows = array_map(function ($row) {
                return array_map(function ($value) {
                    return strtolower(trim($value));
                }, $row);
            }, $rows);
            foreach ($rows as $key => $val) {
                $position = $key + 1;
                $messages["$key.id.required"] = "Kolom id tidak ditemukan di baris $position";
                $messages["$key.nama.required"] = "Kolom nama tidak ditemukan di baris $position";
                $messages["$key.harga_jual.required"] = "Kolom harga jual tidak ditemukan di baris $position";
                $messages["$key.kategori.required"] = "Kolom kategori tidak ditemukan di baris $position";
                $messages["$key.satuan.required"] = "Kolom satuan tidak ditemukan di baris $position";
                if (array_key_exists('barcode', $val))
                    $messages["$key.barcode.distinct"] = "Kolom barcode '" . $val['barcode'] . "' sudah dipakai, harap periksa kembali baris $position";
            }
            // dd($rows);
            $validator = Validator::make($rows, [
                '*.nama' => 'required',
                '*.harga_jual' => 'required',
                '*.barcode' => ['nullable', 'distinct:strict', function ($attribute, $value, $fail) use ($rows, $req) {
                    // Mendapatkan indeks dari atribut yang sedang divalidasi
                    preg_match('/\d+/', $attribute, $matches);
                    $index = $matches[0];

                    // Validasi barcode menggunakan aturan kustom ProductCode
                    $id = $rows[$index]['id'] ?? null;
                    $rule = new ProductCode($req->outlet_id, $id);

                    if (!$rule->passes($attribute, $value)) {
                        $fail($rule->message());
                    }
                }],
                '*.kategori' => 'required',
                '*.satuan' => 'required'
            ], $messages);
            if ($validator->fails()) {
                // dd($validator);
                $errors = $validator->errors()->toArray();
                $errors = array_map(function ($key, $value) {
                    $newKey = preg_replace('/^\d+\./', '', $key);
                    return [$newKey => $value];
                }, array_keys($errors), $errors);
                $errors = array_merge(...$errors);
            }
        }
        return [
            'rows' => $rows,
            'errors' => $errors
        ];
    }

    // make folder temp is not available at server
    public static function makeDir($path)
    {
        return is_dir($path) || mkdir($path);
    }
}
