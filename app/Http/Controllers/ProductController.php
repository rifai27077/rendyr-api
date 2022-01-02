<?php

namespace App\Http\Controllers;

use App\Helpers\ProductHelper;
use App\Imports\ProductsImport;
use App\Models\OrderDetail;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Models\ProductMaterial;
use App\Models\Inventory;
use App\Models\ProductVariance;
use App\Models\ProductXBundle;
use App\Models\ProductXProductMaterial;
use App\Models\ProductXProductVariance;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{

    private $rules, $messages, $attributes;

    // Validation
    public function validation(Request $req, $id = null)
    {
        $this->rules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'product_category_id' => 'required|exists:App\Models\ProductCategory,id',
            'code' => 'nullable|unique:products,code,NULL,id,deleted_at,NULL',
            'uom_id' => 'required|exists:uom,id',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:512',
            'name' => 'required|max:255',
            'sales_price' => 'required',
            'unit_price' => 'nullable',
            'expired_date' => 'nullable',
            'description' => 'nullable',
        ];
        $this->messages = [
            '*.required' => 'Kolom :attribute tidak boleh kosong',
            'product_image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'product_image.max' => 'Ukuran maksimal :attribute 512Kb',
        ];
        $this->attributes = [
            'outlet_id' => 'Outlet',
            'name' => 'Nama',
            'uom_id' => 'Satuan',
            'product_category_id' => 'Kategori',
            'code' => 'Kode Barcode',
            'product_image' => 'Gambar',
            'sales_price' => 'Harga Jual',
        ];
        if ($id) {
            $this->rules['code'] = 'nullable|unique:products,code,' . $id . ',id,deleted_at,NULL';
        }
        return Validator::make($req->all(), $this->rules, $this->messages, $this->attributes);
    }

    // import csv validation
    public function importValidation(Request $req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'file' => 'required|mimes:csv,txt,xlsx|max:4096'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'mimes' => ':attribute harus berformat csv atau xlsx',
            'max' => 'Ukuran maksimal :attribute 4Mb'
        ], [
            'file' => 'File',
            'outlet_id' => 'Outlet'
        ]);
    }

    // Index Page Table
    public function index(Request $req)
    {
        try {
            $data = Product::has('productCategory')->where('outlet_id', $req->outlet_id);
            if ($req->from_sales_order) {
                $data = $data->with('productXProductVariances');
            }
            if ($req->excepts) {
                $data = $data->whereNotIn('id', $req->excepts);
            }
            if ($req->category_id != "") {
                $category = json_decode($req->category_id);
                $data = $data->whereIn('product_category_id', $category);
            }
            $dataTable = DataTables::of($data->orderBy('rate', 'DESC')->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('selling_type_name', function ($data) {
                    return $data->sellingType->name;
                })
                ->addColumn('rate', function ($data) {
                    return $data->rate;
                })
                // ->addColumn('product_image', function ($data) use ($req) {
                //     $image = $req->getSchemeAndHttpHost() . '/image/product/' . $data->image;
                //     return view('component.image_column', compact('image'));
                // })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('uom_name', function ($data) {
                    if ($data->uom_name != null) {
                        return $data->uom_name;
                    } else {
                        return "Pcs";
                    }
                })
                ->editColumn('sales_price', function ($data) {
                    return number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('int_sales_price', function ($data) {
                    return intval($data->sales_price);
                })
                ->addColumn('stock', function ($data) {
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
                        return min($arr);
                    } else {
                        return 'Tanpa Stok';
                    }
                });
                if ($req->with_variant_count && $req->with_variant_count == 1) {
                    $dataTable->addColumn('variant_count', function(Product $data) {
                        return $data->variantCount();
                    });
                }
                return $dataTable->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Index Page Table
    public function indexLookUp(Request $req)
    {
        try {
            $data = Product::has('productCategory')->where('outlet_id', $req->outlet_id);
            if ($req->from_sales_order) {
                $data = $data->with('productXProductVariances');
            }
            if ($req->excepts) {
                $data = $data->whereNotIn('id', $req->excepts);
            }
            return DataTables::of($data->orderBy('rate', 'DESC')->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('selling_type_name', function ($data) {
                    return $data->sellingType->name;
                })
                ->addColumn('rate', function ($data) {
                    return $data->rate;
                })
                ->addColumn('product_image', function ($data) use ($req) {
                    $image = $req->getSchemeAndHttpHost() . '/image/product/' . $data->image;
                    return view('component.image_column', compact('image'));
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('sales_price', function ($data) {
                    return number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('int_sales_price', function ($data) {
                    return intval($data->sales_price);
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All For Sale Products Which Has Stock
    public function all(Request $req)
    {
        try {
            // Query Data
            $data = Product::whereHas('inventory', function (Builder $query) {
                $query->where('quantity', '!=', 0);
            })->where([
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1]
            ])->with('productCategory', 'inventory', 'promo')->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Fetch for cashier card mode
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
            }
            $data = $data->with('productXProductVariances')->orderBy('created_at', 'ASC')->get();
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
                $item['has_commission'] = $item->commissionXProducts()->count() == 0 ? 0 : 1;
                if ($manageStock) {
                    $item['stock'] = min($arr);
                }
                return collect($item)->forget('product_x_product_materials');
            });
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Fetch for cashier table mode
    public function getProductTableMode(Request $req)
    {
        try {
            $product = Product::has('productXProductMaterials')->has('productCategory')->with('productXProductVariances')->where([
                ['outlet_id', $req->outlet_id],
                ['selling_type_id', 1],
                ['is_sales', 1]
            ]);
            // Filter Category
            if ($req->categoryId != null && $req->categoryId != 'all') {
                $product->where('product_category_id', $req->categoryId);
            }
            // Query Data
            return DataTables::of($product->get())
                ->addIndexColumn()
                ->addColumn('discount', function ($data) {
                    if ($data->promo) {
                        if (date('Y-m-d') > date('Y-m-d', strtotime($data->promo->end_date))) {
                            $promoAmount = '-';
                        } else {
                            if ($data->promo->amount != 0) {
                                if ($data->promo->is_percent == 1 && $data->promo->amount != 0) {
                                    $promoAmount = 'Diskon ' . ($data->promo->amount * 100) . '%';
                                } else {
                                    $promoAmount = 'Diskon ' . number_format($data->promo->amount, 0, null, '.');
                                }
                            } else {
                                $promoAmount = '';
                            }
                        }
                        return $promoAmount;
                    }
                    return '';
                })
                ->editColumn('sales_price', function ($data) {
                    return number_format($data->sales_price, 0, null, '.');
                })
                ->addColumn('is_percent', function ($data) {
                    return $data->promo->is_percent ?? 0;
                })
                ->addColumn('raw_sales_price', function ($data) {
                    return $data->sales_price;
                })
                ->addColumn('promo_amount', function ($data) {
                    return $data->promo->amount ?? 0;
                })
                ->addColumn('expired_date', function ($data) {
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
                })
                ->addColumn('is_expired', function ($data) {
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
                })
                ->addColumn('stock', function (Product $data) {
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
                        return min($arr);
                    } else {
                        return 'Tanpa Stok';
                    }
                })
                ->addColumn('manage_stock', function ($data) {
                    return $data->maintain_stock;
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function otherProductDataTable(Request $req)
    {
        try {
            // Query Data
            $data = Product::where([
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1],
                ['selling_type_id', 2]
            ])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'other-transaction';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.other_transaction_action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price, 0, null, '.');
                })
                ->addColumn('stock', function ($data) {
                    return $data->productXProductMaterials[0]->productMaterial->inventory->quantity . ' ' . $data->productXProductMaterials[0]->productMaterial->uom->name;
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All For Sale Other Products Which Has Stock - Other Transaction Page
    public function fetchOtherProduct(Request $req)
    {
        try {
            $where = [
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1],
                ['selling_type_id', 2],
                ['name', 'like', "%$req->search%"],
            ];
            // If Filter Category
            if ($req->product_category_id != null) {
                array_push($where, ['product_category_id', $req->product_category_id]);
            }
            // Query Data
            $data = Product::where($where)->with('productCategory', 'promo')->get();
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
                if (date('Y-m-d') > date('Y-m-d', strtotime($item->promo->end_date))) {
                    $promoExpired = true;
                    $item->promo->amount = 0;
                } else {
                    $promoExpired = false;
                }
                $item['is_promo_expired'] = $promoExpired;
                $item['is_expired'] = $isExpired;
                $item['manage_stock'] = $manageStock;
                $item['expired_date'] = round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                $item['stock'] = min($arr);
                if ($manageStock) {
                    $item['stock'] = min($arr);
                }
                return $item;
            });
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get
    public function getForMaster(Request $req, $id)
    {
        try {
            $data = Product::find($id);
            if (!$data) return response()->json([], 201);
            $data = Product::whereId($id)->get()->transform(function (Product $item) {
                $selectedProductId = [];
                $selectedBundle = [];
                foreach ($item->parentProductBundle as $index => $value) {
                    array_push($selectedProductId, $value->id);
                    array_push($selectedBundle, [
                        $index + 1, $value->contentProduct->image, $value->content_product_name, $value->quantity . " Pcs", null, $value->content_product_id
                    ]);
                }
                $item['selected_product_id'] = $selectedProductId;
                $item['selected_bundle'] = $selectedBundle;
                $item['expired_date'] = $item->productXProductMaterials->first()->productMaterial->expired_date ?? null;
                $item['unit_price'] = $item->productXProductMaterials->first()->productMaterial->inventory->unit_price ?? 0;
                $item['product_category_name'] = $item->productCategory->name ?? '';
                $item['promo_name'] = $item->promo->name ?? '';
                $item['is_bundle_content'] = $item->contentProductBundle;
                return $item;
            });
            return response()->json($data[0], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get 1 Row Data - General Use
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = Product::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('productCategory', 'promo', 'productXProductMaterials.productMaterial.inventory')->get();
            $data->transform(function ($item) {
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
                                array_push($arr, ($stock . ' ' . $value->quantity));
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
            // Return JSON
            return response()->json($data[0]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Order Histories - Detail Page
    public function orderHistory(Request $req, $id)
    {
        try {
            // Query Data
            $data = OrderDetail::with('order')->where([
                ['outlet_id', $req->outlet_id],
                ['product_id', $id]
            ])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('order_code', function ($data) {
                    return $data->order->code;
                })
                ->addColumn('order_customer_name', function ($data) {
                    return $data->order->customer_name;
                })
                ->addColumn('order_amount', function ($data) {
                    return 'Rp ' . number_format($data->amount);
                })
                ->addColumn('order_total_amount', function ($data) {
                    return 'Rp ' . number_format($data->total_amount);
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Order Histories - Detail Page graphic
    public function graphicHistory(Request $req, $id)
    {
        try {
            // Query Data
            $data = OrderDetail::with('order')->where([
                ['outlet_id', $req->outlet_id],
                ['product_id', $id]
            ])->selectRaw('DAY(created_at) as date,SUM(final_amount) as final_amount,SUM(quantity) as quantity')->groupBy('date')->get();

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // general product graphic
    public function generalGraphicYear(Request $req)
    {
        try {
            // Query Data
            $data = OrderDetail::with('order')->where([
                ['outlet_id', $req->outlet_id],

            ])->whereBetween('created_at', [Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                ->selectRaw('MONTH(created_at) as month,final_amount,quantity,product_id,product_name')->orderBy('month')->get();

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    public function generalGraphicMonth(Request $req)
    {
        try {
            // Query Data
            $data = OrderDetail::with('order')->where([
                ['outlet_id', $req->outlet_id],

            ])->whereBetween('created_at', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                ->selectRaw('DATE(created_at) as day,MONTH(created_at) as month,final_amount,quantity,product_id,product_name')->orderBy('day')->get();

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    public function generalGraphicCategoryMonth(Request $req)
    {
        try {
            // Query Data
            $data = Order::selectRaw('
            product_categories.id     as product_category_id,
            product_categories.name     as product_category_name,
            DATE(order_details.created_at)     as day,
            order_details.final_amount as final_amount')

                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->whereBetween('order_details.created_at', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->outlet_id)
                ->where('order_details.deleted_at', null)
                ->orderBy('day')
                ->get();

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    public function generalGraphicCategory(Request $req)
    {
        try {
            // Query Data
            $data = Order::selectRaw('
            product_categories.id       as product_category_id,
            product_categories.name     as product_category_name,
            MONTH(order_details.created_at)           as month,
            order_details.final_amount  as final_amount')
                ->whereBetween('order_details.created_at', [Carbon::now()->subMonth(12)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                ->Join('order_details', 'order_details.order_id', '=', 'orders.id')
                ->Join('products', 'products.id', '=', 'order_details.product_id')
                ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                ->where('orders.workstate_id', 2)
                ->where('orders.outlet_id', $req->outlet_id)
                ->where('order_details.deleted_at', null)
                ->orderBy('month')
                ->get();

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // graphic per line
    public function lineGraphicMonth(Request $req, $outletId, $productId)
    {
        try {

            // Query Data
            $orderDetail = OrderDetail::where('created_at', '>=', Carbon::now()->subDays(30));
            $orderDetail = $orderDetail->where([
                ['product_id', $productId],
                ['outlet_id', $outletId]
            ]);

            $orderDetail = $orderDetail->selectRaw('SUM(final_amount) as final_amount, date_format(created_at, "%d-%m-%Y") as transaction_date')
                ->groupBy('transaction_date')->get();

            $categories = CarbonPeriod::create(Carbon::now()->subDays(29)->format('Y-m-d'), Carbon::now()->addDay()->format('Y-m-d'));
            $categories = $categories->toArray();
            $periodes = $categories;

            for ($a = 0; $a < count($periodes); $a++) {
                $periodes[$a] = $periodes[$a]->format('d-m-Y');
            }

            $data = ['value' => [], 'data' => $orderDetail->pluck('final_amount', 'transaction_date'), 'categories' => $categories, 'periodes' => $periodes];

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // graphic per line
    public function lineGraphicYear(Request $req, $outletId, $productId)
    {
        try {

            $periodes = CarbonPeriod::create(Carbon::now()->subDays(365)->format('Y-m-d'), '1 month', Carbon::now()->format('Y-m-d'));

            $periodes = $periodes->toArray();

            // $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
            $monthNumber = [];
            // $monthNumber = $monthNumber;
            for ($a = 0; $a < count($periodes); $a++) {
                // $periodes[$a] = $periodes[$a]->format('F Y');
                array_push($monthNumber, $periodes[$a]->format('Y-m'));
                if ($periodes[$a]->format('F') == "January") {
                    $periodes[$a] =  "Januari " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "February") {
                    $periodes[$a] =  "Februari " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "March") {
                    $periodes[$a] =  "Maret " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "May") {
                    $periodes[$a] =  "Mei " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "June") {
                    $periodes[$a] =  "Juni " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "July") {
                    $periodes[$a] =  "Juli " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "August") {
                    $periodes[$a] =  "Agustus " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "October") {
                    $periodes[$a] =  "Oktober " . $periodes[$a]->format('Y');
                } else if ($periodes[$a]->format('F') == "December") {
                    $periodes[$a] =  "Desember " . $periodes[$a]->format('Y');
                } else {
                    $periodes[$a] =  $periodes[$a]->format('F Y');
                }
            }

            // dd($period);

            // Query Data
            $orderDetail = OrderDetail::where('created_at', '>=', Carbon::now()->subDays(365)->format('Y-m-d'));
            $orderDetail = OrderDetail::where([
                ['product_id', $productId],
                ['outlet_id', $outletId]
            ]);

            $orderDetail = $orderDetail->selectRaw('SUM(final_amount) as final_amount, date_format(created_at, "%Y-%m") as transaction_date')
                ->groupBy('transaction_date')->get();

            $categories = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $categories = $categories;

            $data = ['value' => [], 'data' => $orderDetail->pluck('final_amount', 'transaction_date'), 'categories' => $periodes, 'month_number' => $monthNumber];

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Data
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $product = DB::transaction(function () use ($req) {
                $product = new Product();
                // Upload Image
                $imageName = 'default-product.svg';
                if ($req->hasFile('product_image')) {
                    $image = $req->file('product_image');
                    $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('image/product'), $imageName);
                }
                $product->outlet_id = $req->outlet_id;
                $product->is_service = $req->type;
                $product->uom_id = $req->uom_id;
                $product->uom_name = $req->uom_name;
                $product->selling_type_id = 1;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->image = $imageName;
                $product->is_sales = 1;
                $product->is_bundle = $req->is_bundle ?? 0;
                $product->is_retail = 1;
                $maintain_stock = $req->maintain_stock ?? 0;
                if ($product->is_bundle == 1) {
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $key => $value) {
                        $contentProduct = Product::find($value[3]);
                        if ($contentProduct->maintain_stock == 1) {
                            $maintain_stock = 1;
                            break;
                        }
                    }
                }
                $product->maintain_stock = $maintain_stock;
                $product->sales_price = str_replace(['.', ','], ['', ''], $req->sales_price);
                $product->description = $req->description;
                $product->save();
                if ($product->is_retail == 1) {
                    // Insert ProductMaterial
                    $material = new ProductMaterial();
                    $material->outlet_id = $req->outlet_id;
                    $material->uom_id = 4;
                    $material->is_bundle = $product->is_bundle;
                    $material->is_retail = $product->is_retail;
                    $material->name = $req->name;
                    $material->description = $req->description;
                    $material->expired_date = $req->expired_date == "" ? null : $req->expired_date;
                    $material->save();
                    // Insert Inventory
                    $inventory = new Inventory();
                    $inventory->outlet_id = $req->outlet_id;
                    $inventory->uom_id = 4;
                    $inventory->product_material_id = $material->id;
                    $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price != "" ? $req->unit_price : $product->sales_price);
                    $inventory->save();
                    // Insert ProductXProductMaterial
                    $productXProductMaterial = new ProductXProductMaterial();
                    $productXProductMaterial->outlet_id = $req->outlet_id;
                    $productXProductMaterial->product_id = $product->id;
                    $productXProductMaterial->product_material_id = $material->id;
                    $productXProductMaterial->quantity = 1;
                    $productXProductMaterial->total_unit_price = ($inventory->unit_price * $productXProductMaterial->quantity);
                    $productXProductMaterial->save();
                }
                if ($product->is_bundle == 1) {
                    // Insert ProductXBundle
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $data) {
                        $productXBundle = new ProductXBundle();
                        $productXBundle->outlet_id = $req->outlet_id;
                        $productXBundle->parent_product_id = $product->id;
                        $productXBundle->content_product_id = $data[3];
                        $productXBundle->content_product_name = $data[1];
                        $productXBundle->quantity = explode(" ", $data[2])[0];
                        $productXBundle->save();
                    }
                }
                return $product;
            });
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Produk!',
                'id' => $product->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // import excel
    public function import(Request $req)
    {
        $validator = $this->importValidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            return DB::transaction(function () use ($req) {
                $file = $req->file('file');
                if ($file) {
                    $filename = $file->getClientOriginalName();
                    ProductHelper::makeDir(public_path('temp'));
                    $file->move(public_path('temp'), $filename);
                    try {
                        Excel::import(new ProductsImport($req->outlet_id), public_path('temp') . "/" . $filename);
                    } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                        $failures = $e->failures();
                        $error = [];
                        foreach ($failures as $failure) {
                            $key = $failure->attribute();
                            $value = $failure->errors();
                            $error[$key] = $value;
                        }
                        unlink(public_path('temp') . "/" . $filename);
                        return response()->json($error, 422);
                    }
                    unlink(public_path('temp') . "/" . $filename);
                    // Return Response
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Berhasil Menambah Produk!',
                    ]);
                }
            });
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update Data
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $query = DB::transaction(function () use ($req, $id) {
                $product = Product::find($id);
                // Upload Image
                if ($req->hasFile('product_image')) {
                    // Delete Old Image
                    if ($product->image !== 'default-product.svg') {
                        unlink(public_path('image/product/' . $product->image));
                    }
                    // Upload Image
                    $image = $req->file('product_image');
                    $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('image/product'), $imageName);
                    $product->image = $imageName;
                }
                $product->outlet_id = $req->outlet_id;
                $product->uom_id = $req->uom_id;
                $product->uom_name = $req->uom_name;
                $product->is_service = $req->type;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->is_bundle = $req->is_bundle ?? 0;
                $maintain_stock = $req->maintain_stock ?? 0;
                if ($product->is_bundle == 1) {
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $key => $value) {
                        $contentProduct = Product::find($value[3]);
                        if ($contentProduct->maintain_stock == 1) {
                            $maintain_stock = 1;
                            break;
                        }
                    }
                }
                $product->maintain_stock = $maintain_stock;
                $product->sales_price = str_replace(['.', ','], ['', ''], $req->sales_price);
                $product->description = $req->description;
                $product->save();
                if ($product->is_retail == 1) {
                    $productXProductMaterial = ProductXProductMaterial::where('product_id', $product->id)->first();
                    // Update ProductMaterial
                    $material = ProductMaterial::find($productXProductMaterial->product_material_id);
                    $material->is_bundle = $product->is_bundle;
                    $material->is_retail = $product->is_retail;
                    $material->name = $req->name;
                    $material->description = $req->description;
                    $material->expired_date = $req->expired_date == "" ? null : $req->expired_date;
                    $material->save();
                    // Update Inventory
                    $inventory = Inventory::where('product_material_id', $material->id)->first();
                    $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price != "" ? $req->unit_price : $product->sales_price);
                    $inventory->save();
                }
                // Update Parent Product Bundle
                if ($product->contentProductBundle) {
                    $parentProduct = Product::find($product->contentProductBundle->parentProduct->id);
                    if ($parentProduct->maintain_stock == 0) {
                        $parentProduct->maintain_stock = $product->maintain_stock;
                    }
                    $parentProduct->save();
                }
                // Delete Old ProductXBundle
                ProductXBundle::where('parent_product_id', $id)->forceDelete();
                if ($product->is_bundle == 1) {
                    // Insert ProductXBundle
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $data) {
                        $productXBundle = new ProductXBundle();
                        $productXBundle->outlet_id = $req->outlet_id;
                        $productXBundle->parent_product_id = $product->id;
                        $productXBundle->content_product_id = $data[3];
                        $productXBundle->content_product_name = $data[1];
                        $productXBundle->quantity = explode(" ", $data[2])[0];
                        $productXBundle->save();
                    }
                }
                return $product;
            });
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Produk!',
                'id' => $query->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Delete Data
    public function delete($id)
    {
        try {
            $product = Product::find($id);
            $productXProductMaterial = ProductXProductMaterial::where('product_id', $id);
            // Delete Old Image
            if ($product->image != 'default-product.svg') {
                unlink(public_path('image/product/' . $product->image));
            }
            // Delete Product Material
            if ($product->is_retail == 1) {
                if (!empty($productXProductMaterial->first())) {
                    ProductMaterial::whereId($productXProductMaterial->first()->product_material_id)->delete();
                }
            }
            // Delete ProductXBundle
            if ($product->is_bundle == 1) {
                ProductXBundle::where('parent_product_id', $product->id)->forceDelete();
            }
            // Delete ProductXProductMaterial
            if ($productXProductMaterial->count() != 0) {
                $productXProductMaterial->forceDelete();
            }
            // Delete Product Data
            $product->delete();
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Produk'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get Product Varian
    public function getProductVarian(Request $req, $product_id)
    {
        try {
            $data = ProductXProductVariance::where([
                ['product_id', $product_id],
                ['outlet_id', $req->outlet_id]
            ])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($data) {
                    return $data->productVariance->name ?? '';
                })
                ->addColumn('action', function ($data) use ($product_id, $req) {
                    $productId = $product_id;
                    $req->has('purpose') && $req->purpose == 'cashier' ? $purpose = 'cashier' : $purpose = 'display';
                    return view('component.product_varian_action_column', compact('data', 'productId', 'purpose'))->render();
                })
                ->addColumn('product_image', function (ProductXProductVariance $data) use ($req) {
                    return $data->product->image ?? 'default-product.svg';
                })
                ->addColumn('varian_name', function (ProductXProductVariance $data) use ($req) {
                    return $data->productVariance->name ?? '';
                })
                ->addColumn('product_name', function ($data) use ($req) {
                    return $data->product->name ?? '';
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Select Product Varian
    public function selectProductVarian(Request $req)
    {
        try {
            $data = ProductVariance::where('outlet_id', $req->outlet_id)->whereDoesntHave('productXProductVariance', function (Builder $query) use ($req) {
                $query->where('product_id', $req->id);
            })->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $purpose = 'select';
                    $productId = $req->id;
                    return view('component.product_varian_action_column', compact('data', 'purpose', 'productId'))->render();
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Product Varian
    public function storeProductVarian(Request $req)
    {
        try {
            // Store Data
            $data = new ProductXProductVariance;
            $data->outlet_id = $req->outlet_id;
            $data->product_id = $req->product_id;
            $data->product_variance_id = $req->product_variance_id;
            $data->additional_price = $req->additional_price;
            $data->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function changeProductVarianAdditionalPrice(Request $req)
    {
        try {
            // Change Price
            $data = ProductXProductVariance::where([
                ['product_id', $req->product_id],
                ['product_variance_id', $req->product_variance_id]
            ])->first();
            $data->additional_price = $req->additional_price;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteProductVarian(Request $req)
    {
        try {
            // Delete Data
            ProductXProductVariance::where([
                ['product_id', $req->product_id],
                ['product_variance_id', $req->product_variance_id]
            ])->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getUnbundledDataTable(Request $req)
    {
        try {
            $data = Product::where([
                ['is_bundle', 0],
                ['outlet_id', $req->outlet_id]
            ])->whereNotIn('id', json_decode($req->selected_id));
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name ?? '';
                })
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('has_varian', function ($data) {
                    return json_encode($data->productXProductVariances);
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Product With No Promo
    public function getNoPromo(Request $req, $promo_id)
    {
        try {
            $data = Product::has('productCategory')->where([
                ['promo_id', null],
                ['outlet_id', $req->outlet_id]
            ]);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getProductHasProductMaterial(Request $req)
    {
        try {
            $data = Product::has('productCategory')->where([
                ['is_retail', 0],
                ['outlet_id', $req->outlet_id]
            ]);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getNoProductMaterial(Request $req)
    {
        try {
            $data = Product::has('productCategory')->where([
                ['is_retail', 1],
                ['is_bundle', 0],
                ['outlet_id', $req->outlet_id]
            ]);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function activateRecipe(Request $req)
    {
        try {
            $products = json_decode($req->products_id, true);
            foreach ($products as $value) {
                $product = Product::find($value['id']);
                $product->is_retail = 0;
                $product->save();
            }
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Produk!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function nonActivateRecipe(Request $req, $id)
    {
        try {
            $product = Product::find($id);
            $product->is_retail = 1;
            $product->save();
            $productXProductMaterial = ProductXProductMaterial::where('product_id', $id);
            $productXProductMaterial->forceDelete();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menonaktifkan Resep!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // top 10 best selling product
    public function bestSell(Request $req)
    {
        try {
            $data = Product::has('productXProductMaterials')->has('productCategory')->where([
                ['products.outlet_id', $req->outlet_id],
                ['selling_type_id', 1],
                ['is_sales', 1]
            ])
                ->join('order_details', 'order_details.product_id', '=', 'products.id')
                ->selectRaw('SUM(final_amount) as final_amount, SUM(quantity) as quantity,products.name')
                ->groupBy('products.id')
                ->orderBy('quantity', 'DESC')
                ->whereBetween('order_details.created_at', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
                ->limit(10)
                ->get();

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
