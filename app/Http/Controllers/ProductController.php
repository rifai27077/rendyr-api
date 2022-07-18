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
use Illuminate\Support\Facades\Storage;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Rules\ProductCode;
use Maatwebsite\Excel\Facades\Excel;
use Intervention\Image\ImageManagerStatic as Image;

class ProductController extends Controller
{

    private $rules, $messages, $attributes;

    // form validation
    public function validation(Request $req, $id = null)
    {
        $this->rules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'product_category_id' => 'required|exists:App\Models\ProductCategory,id',
            'code' => ['nullable', new ProductCode($req->outlet_id)],
            'uom_id' => 'required|exists:uom,id',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'name' => 'required|max:255',
            'sales_price' => 'required',
            'unit_price' => 'nullable',
            'expired_date' => 'nullable',
            'description' => 'nullable',
        ];
        $this->messages = [
            '*.required' => 'Kolom :attribute tidak boleh kosong',
            'product_image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'product_image.max' => 'Ukuran maksimal :attribute 5Mb',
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
            $this->rules['code'] = 'nullable|unique:products,code,' . $id . ',id,outlet_id,' . $req->outlet_id .  ',deleted_at,NULL';
        }
        return Validator::make($req->all(), $this->rules, $this->messages, $this->attributes);
    }

    // import excel validation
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

    // datatable
    public function index(Request $req)
    {
        try {
            $data = Product::where('outlet_id', $req->outlet_id);
            if ($req->has('from_sales_order') && $req->from_sales_order != '') {
                $data = $data->with('productXProductVariances');
            }
            if ($req->has('excepts') && $req->excepts != '') {
                $data = $data->whereNotIn('id', $req->excepts);
            }
            if ($req->has('users') && $req->users != '') {
                $data = $data->whereDoesntHave('commissionXEmployee', function (Builder $query) use ($req) {
                    $query->whereIn('employee_id', $req->users);
                });
            }
            if ($req->has('onlineResellers') && $req->onlineResellers != '') {
                $data = $data->whereDoesntHave('commissions.commisionXOnlineReseller', function (Builder $query) use ($req) {
                    $query->whereIn('online_reseller_id', $req->onlineResellers);
                    if ($req->has('deleted') && $req->deleted != '') {
                        $query->whereNotIn('product_id', $req->deleted);
                    }
                });
            }
            if ($req->has('category_id') && $req->category_id != '') {
                $category = json_decode($req->category_id);
                $data = $data->whereIn('product_category_id', $category);
            }
            $data = $data->orderBy('rate', 'DESC')->orderBy('created_at', 'DESC');
            $dataTable = DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('is_category_deleted', function ($data) {
                    return $data->productCategory->trashed();
                })
                ->addColumn('selling_type_name', function ($data) {
                    return $data->sellingType->name ?? '';
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('uom_name', function ($data) {
                    if ($data->uom_name != null) return $data->uom_name;
                    else return "Pcs";
                })
                ->editColumn('sales_price', function ($data) {
                    return number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('int_sales_price', function ($data) {
                    return intval($data->sales_price);
                })
                ->addColumn('is_bundle_content', function ($data) {
                    return $data->contentProductBundle == null ? 0 : 1;
                })
                ->addColumn('stock', function ($data) {
                    return ProductHelper::getStock($data);
                });
            // add product variant count column
            if ($req->has('with_variant_count') && $req->with_variant_count == 1) {
                $dataTable->addColumn('variant_count', function (Product $data) {
                    return $data->variantCount();
                });
            }
            return $dataTable->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function indexSellingReturn(Request $req)
    {
        try {
            $data = Product::where('outlet_id', $req->outlet_id);
            if ($req->has('from_sales_order') && $req->from_sales_order != '') {
                $data = $data->with('productXProductVariances');
            }
            if ($req->has('excepts') && $req->excepts != '') {
                $data = $data->whereNotIn('id', $req->excepts);
            }
            if ($req->has('onlineResellers') && $req->onlineResellers != '') {
                $data = $data->whereDoesntHave('commissions.commisionXOnlineReseller', function (Builder $query) use ($req) {
                    $query->whereIn('online_reseller_id', $req->onlineResellers);
                    if ($req->has('deleted') && $req->deleted != '') {
                        $query->whereNotIn('product_id', $req->deleted);
                    }
                });
            }
            if ($req->has('category_id') && $req->category_id != '') {
                $category = json_decode($req->category_id);
                $data = $data->whereIn('product_category_id', $category);
            }
            $data = $data->orderBy('rate', 'DESC')->orderBy('created_at', 'DESC');
            $dataTable = DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('is_category_deleted', function ($data) {
                    return $data->productCategory->trashed();
                })
                ->addColumn('selling_type_name', function ($data) {
                    return $data->sellingType->name ?? '';
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('uom_name', function ($data) {
                    if ($data->uom_name != null) return $data->uom_name;
                    else return "Pcs";
                })
                ->editColumn('sales_price', function ($data) {
                    return number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('int_sales_price', function ($data) {
                    return intval($data->sales_price);
                })
                ->addColumn('is_bundle_content', function ($data) {
                    return $data->contentProductBundle == null ? 0 : 1;
                })
                ->addColumn('stock', function ($data) {
                    return ProductHelper::getStock($data);
                });
            // add product variant count column
            if ($req->has('with_variant_count') && $req->with_variant_count == 1) {
                $dataTable->addColumn('variant_count', function (Product $data) {
                    return $data->variantCount();
                });
            }
            return $dataTable->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // look up datatable
    public function indexLookUp(Request $req)
    {
        try {
            $data = Product::has('productCategory')->where('outlet_id', $req->outlet_id);
            if ($req->has('from_sales_order') && $req->from_sales_order != '') {
                $data = $data->with('productXProductVariances');
            }
            if ($req->has('excepts') && $req->excepts != '') {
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

    // fetch
    public function fetch(Request $req)
    {
        $whereArr = [
            ['outlet_id', $req->outlet_id],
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
        $data = Product::with('productXProductVariances')
            ->has('productXProductMaterials')
            ->has('productCategory')
            ->where($whereArr);
        // search
        if ($req->has('search') && $req->search != "") {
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
        $data = $data->orderBy('created_at', 'ASC');
        // get count
        $count = $data->count();
        // paginate data
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        // add more attribute
        $data = $data->transform(function (Product $item) {
            return ProductHelper::addAttribute($item);
        });
        // return response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // fetch productXProductVariance data
    public function getProductXProductVariance(Request $req, $productId)
    {
        $data = ProductXProductVariance::where('product_id', $productId)->get()->transform(function (ProductXProductVariance $item) {
            $item->variant_name = $item->productVariance->name ?? '';
            return $item;
        });
        // return JSON
        return response()->json($data, 200);
    }

    // fetch (cashier list mode)
    public function getProductTableMode(Request $req)
    {
        try {
            $whereArr = [
                ['outlet_id', $req->outlet_id],
                ['selling_type_id', 1],
                ['is_sales', 1],
            ];
            // filter category
            if ($req->has('categoryId') && $req->categoryId != '') {
                if ($req->categoryId == 'favourite') {
                    array_push($whereArr, ['rate', '>=', 3]);
                }
                if ($req->categoryId != 'all' && $req->categoryId != 'favourite') {
                    array_push($whereArr, ['product_category_id', $req->categoryId]);
                }
            }
            $product = Product::has('productXProductMaterials')->has('productCategory')->with('productXProductVariances')->where($whereArr);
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
                    return ProductHelper::getExpired($data);
                })
                ->addColumn('is_expired', function ($data) {
                    return ProductHelper::isExpired($data);
                })
                ->addColumn('stock', function (Product $data) {
                    return ProductHelper::getStock($data);
                })
                ->addColumn('manage_stock', function ($data) {
                    return $data->maintain_stock;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // datatable other products UNUSED FOR NOW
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
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price, 0, null, '.');
                })
                ->addColumn('stock', function ($data) {
                    return $data->productXProductMaterials[0]->productMaterial->inventory->quantity . ' ' . $data->productXProductMaterials[0]->productMaterial->uom->name;
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch other products UNUSED FOR NOW
    public function fetchOtherProduct(Request $req)
    {
        try {
            $where = [
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1],
                ['selling_type_id', 2],
                ['name', 'like', "%$req->search%"],
            ];
            // filter category
            if ($req->has('product_category_id') && $req->product_category_id != '') {
                array_push($where, ['product_category_id', $req->product_category_id]);
            }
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
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get for master data menu
    public function getForMaster($id)
    {
        try {
            $data = Product::find($id);
            if (!$data) return response()->json([], 204);
            $selectedProductId = [];
            $selectedBundle = [];
            foreach ($data->parentProductBundle as $index => $value) {
                array_push($selectedProductId, $value->content_product_id);
                array_push($selectedBundle, [
                    $index + 1, $value->contentProduct->image, $value->content_product_name, $value->quantity . " Pcs", null, $value->content_product_id
                ]);
            }
            $data->selected_product_id = $selectedProductId;
            $data->selected_bundle = $selectedBundle;
            $data->expired_date = $data->productXProductMaterials->first()->productMaterial->expired_date ?? null;
            $data->unit_price = $data->productXProductMaterials->first()->productMaterial->inventory->unit_price ?? 0;
            $data->product_category_name = $data->productCategory->name ?? '';
            $data->is_category_deleted = $data->productCategory->trashed();
            $data->promo_name = $data->promo->name ?? '';
            $data->is_bundle_content = $data->contentProductBundle == null ? 0 : 1;
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get(Request $req, $id)
    {
        try {
            $data = Product::with('productCategory', 'promo', 'productXProductMaterials.productMaterial.inventory', 'outlet')->find($id);
            $removeProductXProductMaterials = false;
            $data = ProductHelper::addAttribute($data, $removeProductXProductMaterials);
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get order histories
    public function orderHistory(Request $req, $id)
    {
        try {
            // Query Data
            $data = OrderDetail::with('order')->where([
                ['outlet_id', $req->outlet_id],
                ['product_id', $id]
            ])->orderBy('created_at', 'DESC');
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('order_code', function ($data) {
                    return $data->order->code ?? '';
                })
                ->addColumn('order_customer_name', function ($data) {
                    return $data->order->customer_name ?? 'Walk in Customer';
                })
                ->addColumn('order_amount', function ($data) {
                    return 'Rp ' . number_format($data->amount);
                })
                ->addColumn('order_total_amount', function ($data) {
                    return 'Rp ' . number_format($data->total_amount);
                })
                ->editColumn('quantity', function ($data) {
                    if (fmod($data->quantity, 1) % 1 == 0) {
                        return intval($data->quantity);
                    } else {
                        return number_format($data->quantity, 1);
                    }
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get order histories chart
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

    // general product annual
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

    // general product monthly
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

    // general product category monthly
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

    // general product category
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

    // store data
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $product = DB::transaction(function () use ($req) {
                $product = new Product();
                $filePath = "kasair/image/product/default-product.svg";
                // upload image s3
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                if ($req->hasFile('product_image')) {
                    $image = $req->file('product_image');
                    $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $compressedImg = Image::make($image->getRealPath());
                    $compressedImg->resize(null, 211, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })->encode('jpg', 50);
                    $filePath = "kasair/" . $year . "/" . $month . "/images/product/" . $imageName;
                    Storage::disk('s3')->put($filePath, $compressedImg);
                }
                $product->outlet_id = $req->outlet_id;
                $product->is_service = $req->type;
                $product->uom_id = $req->uom_id;
                $product->uom_name = $req->uom_name;
                $product->selling_type_id = 1;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->image = $filePath;
                $product->is_sales = 1;
                $product->is_bundle = $req->is_bundle ?? 0;
                $product->is_retail = 1;
                $product->allow_quote_price = $req->allow_quote_price ?? 0;
                $product->allow_quote_quantity = $req->allow_quote_quantity ?? 0;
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

    // copy data
    public function copy(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $product = DB::transaction(function () use ($req) {
                $product = new Product();
                $filePath = "kasair/image/product/default-product.svg";
                $productSample = Product::whereId($req->sample_product_id)->first();
                if ($productSample) {
                    $filePath = $productSample->image;
                }
                // upload image s3
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                if ($req->hasFile('product_image')) {
                    $image = $req->file('product_image');
                    $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $compressedImg = Image::make($image->getRealPath());
                    $compressedImg->resize(null, 211, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })->encode('jpg', 50);
                    $filePath = "kasair/" . $year . "/" . $month . "/images/product/" . $imageName;
                    Storage::disk('s3')->put($filePath, $compressedImg);
                }
                $product->outlet_id = $req->outlet_id;
                $product->is_service = $req->type;
                $product->uom_id = $req->uom_id;
                $product->uom_name = $req->uom_name;
                $product->selling_type_id = 1;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->image = $filePath;
                // dd($product->image);
                $product->is_sales = 1;
                $product->is_bundle = $req->is_bundle ?? 0;
                $product->is_retail = $req->is_retail ?? 1;
                $product->allow_quote_price = $req->allow_quote_price ?? 0;
                $product->allow_quote_quantity = $req->allow_quote_quantity ?? 0;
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
                } else if ($product->is_retail == 0) {
                    // Copy Product X Product Material
                    $productXProductMaterialSample = ProductXProductMaterial::where('product_id', $req->sample_product_id)->get();
                    if ($productXProductMaterialSample) {
                        $productXProductMaterialSample->transform(function ($item) use ($product) {
                            unset($item['id']);
                            unset($item['deleted_at']);
                            unset($item['created_at']);
                            unset($item['updated_at']);
                            $item['product_id'] = $product->id;
                            return $item;
                        });
                        $productXProductMaterialSample = $productXProductMaterialSample->toArray();

                        // dd($productXProductMaterialSample);
                        ProductXProductMaterial::insert($productXProductMaterialSample);
                    }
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

                // Copy Product Variance
                // Store Data
                // $data = new ProductXProductVariance;
                // $data->outlet_id = $req->outlet_id;
                // $data->product_id = $req->product_id;
                // $data->product_variance_id = $req->product_variance_id;
                // $data->additional_price = $req->additional_price;
                // $data->save();
                $productXProductVarianceSample = ProductXProductVariance::where('product_id', $req->sample_product_id)->get();
                if ($productXProductVarianceSample) {
                    $productXProductVarianceSample->transform(function ($item) use ($product) {
                        unset($item['id']);
                        unset($item['deleted_at']);
                        unset($item['created_at']);
                        unset($item['updated_at']);
                        $item['product_id'] = $product->id;

                        return $item;
                    });

                    $productXProductVarianceSample = $productXProductVarianceSample->toArray();

                    ProductXProductVariance::insert($productXProductVarianceSample);
                }
                // dd($productVarianceSample);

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

    // update data
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $query = DB::transaction(function () use ($req, $id) {
                $product = Product::find($id);
                // upload image s3
                if ($req->hasFile('product_image')) {
                    // delete old image
                    if ($product->image !== 'kasair/image/product/default-product.svg') {
                        if (Storage::disk('s3')->exists($product->image)) {
                            Storage::disk('s3')->delete($product->image);
                        }
                    }
                    $dt = Carbon::now();
                    $year = Carbon::parse($dt)->format('Y');
                    $month = Carbon::parse($dt)->format('m');
                    $image = $req->file('product_image');
                    $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $compressedImg = Image::make($image->getRealPath());
                    $compressedImg->resize(null, 211, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })->encode('jpg', 50);
                    $filePath = "kasair/" . $year . "/" . $month . "/images/product/" . $imageName;
                    Storage::disk('s3')->put($filePath, $compressedImg);
                    $product->image = $filePath;
                }
                $product->outlet_id = $req->outlet_id;
                $product->uom_id = $req->uom_id;
                $product->uom_name = $req->uom_name;
                $product->is_service = $req->type;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->is_bundle = $req->is_bundle ?? $product->is_bundle;
                $product->allow_quote_price = $req->allow_quote_price ?? $product->allow_quote_price;
                $product->allow_quote_quantity = $req->allow_quote_quantity ?? $product->allow_quote_quantity;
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
                    $unitPrice = str_replace(['.', ','], ['', ''], $req->unit_price != "" ? $req->unit_price : $product->sales_price);
                    $productXProductMaterial = ProductXProductMaterial::where('product_id', $product->id)->first();
                    // Update ProductXProductMaterial
                    $productXProductMaterial->total_unit_price = $unitPrice;
                    $productXProductMaterial->save();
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
                    $inventory->unit_price = $unitPrice;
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

    // delete data
    public function delete($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $product = Product::find($id);
                if ($product->contentProduct != null) {
                    return response()->make('', 204);
                }
                $productXProductMaterial = ProductXProductMaterial::where('product_id', $id);
                // delete image
                if ($product->image != 'kasair/image/product/default-product.svg') {
                    if (Storage::disk('s3')->exists($product->image)) {
                        Storage::disk('s3')->delete($product->image);
                    }
                }
                // delete product material
                if ($product->is_retail == 1) {
                    if (!empty($productXProductMaterial->first())) {
                        ProductMaterial::whereId($productXProductMaterial->first()->product_material_id)->delete();
                    }
                }
                // delete bundle relation
                if ($product->is_bundle == 1) {
                    ProductXBundle::where('parent_product_id', $product->id)->forceDelete();
                }
                // delete material relation
                if ($productXProductMaterial->count() != 0) {
                    $productXProductMaterial->forceDelete();
                }
                // delete product
                $product->delete();
            });
            // response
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
        $data = Product::has('productCategory')->where([
            ['promo_id', null],
            ['outlet_id', $req->outlet_id],
            ['name', 'like', "%$req->search%"]
        ])->orWhere([
            ['promo_id', 1],
            ['outlet_id', $req->outlet_id],
            ['name', 'like', "%$req->search%"]
        ])->orderBy('name');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('display_sales_price', function ($data) {
                return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
            })
            ->editColumn('category_name', function ($data) {
                return $data->productCategory->name ?? '-';
            })
            ->orderColumn('DT_RowIndex', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('id', $order);
            })
            ->orderColumn('name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('name', $order);
            })
            ->orderColumn('code', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('code', $order);
            })
            ->orderColumn('display_sales_price', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('sales_price', $order);
            })
            ->filter(function ($query) use ($req) {
                if ($req->has('search') && $req->search != '') {
                    $query->where('name', 'like', "%$req->search%");
                }
            }, true)
            ->make(true);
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
                ->addColumn('has_recipe', function (Product $data) {
                    return $data->getDefaultMaterial() == 0 && $data->productXProductMaterials->count() != 0;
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
                ['allow_quote_quantity', 0],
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
            return DB::transaction(function ($item) use ($req) {
                $products = json_decode($req->products_id, true);
                foreach ($products as $value) {
                    $product = Product::find($value['id']);
                    $product->is_retail = 0;
                    $product->save();
                    ProductXProductMaterial::where('product_id', $value['id'])->delete();
                }
                // Return Success Message
                return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil Menambah Produk!'
                ]);
            });
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function nonActivateRecipe(Request $req, $id)
    {
        try {
            return DB::transaction(function ($item) use ($req, $id) {
                $product = Product::find($id);
                $product->is_retail = 1;
                $product->save();
                ProductXProductMaterial::where('product_id', $id)->whereHas('productMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })->onlyTrashed()->restore();
                ProductXProductMaterial::where('product_id', $id)->whereHas('productMaterial', function (Builder $query) {
                    $query->where('is_retail', 0);
                })->forceDelete();
                // Return Success Message
                return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil Menonaktifkan Resep!'
                ]);
            });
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
