<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Helpers\ProductHelper;
use App\Helpers\StorageHelper;
use App\Http\Requests\ImportProductRequest;
use App\Http\Requests\ProductRequest;
use App\Imports\ProductsImport;
use App\Models\CommissionXProduct;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Models\ProductMaterial;
use App\Models\Inventory;
use App\Models\Po;
use App\Models\ProductCategory;
use App\Models\ProductSimple;
use App\Models\ProductXBundle;
use App\Models\ProductXProductMaterial;
use App\Models\ProductXProductVariance;
use App\Models\StockJournal;
use App\Models\Uom;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Intervention\Image\ImageManagerStatic as Image;

class ProductController extends Controller
{
    protected $defaultFilePath = "kasair/image/product/default-product.svg";

    public function index(Request $req)
    {
        $data = new Product;
        $data = $data->selectImportant()
            ->with(
                'commissionXProducts:id,commission_id,product_id',
                'productXProductMaterials:id,product_id,product_material_id,quantity,total_unit_price',
                'productXProductMaterials.productMaterial:id,uom_id,name,is_bundle,is_retail,min_stock,expired_date,description',
                'productXProductMaterials.productMaterial.inventory:id,product_material_id,uom_id,quantity,unit_price',
                'parentProductBundle:id,parent_product_id,content_product_id,content_product_name,quantity',
                'contentProductBundle:id,parent_product_id,content_product_id,content_product_name,quantity',
                'productCategory:id,name',
                'promo:id,name,amount,start_date,end_date'
            );
        if ($req->has('search') && $req->search != '') {
            $data = $data->where(function ($query) use ($req) {
                $query->where('products.name', 'like', "%$req->search%")
                    ->orWhere('products.code', 'like', "%$req->search%");
            });
        }
        if ($req->has('promo') && $req->promo == 'without-promo') {
            $data = $data->where(function ($query) use ($req) {
                $query->where('products.promo_id', null)
                    ->orWhere('products.promo_id', 1);
            });
        }
        if (($req->has('from_sales_order') && $req->from_sales_order != '') || ($req->has('with_variant_count') && $req->with_variant_count == 1)) {
            $data = $data->with('productXProductVariances:id,outlet_id,product_id,product_variance_id,additional_price');
        }
        if ($req->has('users') && $req->users != '') {
            $data = $data->whereDoesntHave('commissionXEmployee', function (Builder $query) use ($req) {
                $query->whereIn('employee_id', $req->users);
                if ($req->has('commission_id') && $req->commission_id != '')
                    $query = $query->where('commission_x_employee.commission_id', '!=', $req->commission_id);
            });
        }
        if ($req->has('commission_id') && $req->commission_id != '' && !$req->has('purpose')) {
            $data = $data->whereDoesntHave('commissionXProducts', function (Builder $query) use ($req) {
                $query->where('commission_id', '!=', $req->commission_id);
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
        // except ids
        if ($req->has('excepts') && $req->excepts != '')
            $data = $data->whereNotIn('products.id', $req->excepts);
        // category
        if ($req->has('category_id') && $req->category_id != '')
            $data = $data->whereIn('products.product_category_id', $req->category_id);
        $data = $data->where('products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('products.rate', 'DESC')->orderBy('products.created_at', 'DESC');
        $dataTable = DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('is_category_deleted', function ($data) {
                return $data->productCategory->trashed();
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
            });
        // add product variant count column
        if ($req->has('with_variant_count') && $req->with_variant_count == 1) {
            $dataTable->addColumn('variant_count', function (Product $data) {
                return $data->variantCount();
            });
        }
        return $dataTable->make(true);
    }

    public function getAll(Request $req)
    {
        $data = [];
        if ($req->has('outlet_id')) {
            $data = new Product;
            $data = $data->selectImportant()
                ->select(
                    'id',
                    'name',
                    'code',
                    'uom_name',
                    'maintain_stock',
                    'is_service',
                    'is_retail',
                    'sales_price',
                    'description'
                )
                ->where('outlet_id', $req->outlet_id)
                ->orderBy('name', 'ASC')
                ->get();
            $data->each(function ($item) {
                $item->setAppends([]);
            });
        }
        // response
        return response()->json($data);
    }

    public function export(Request $req)
    {
        $result = [];
        if ($req->has('outlet_id')) {
            $data = ProductSimple::select(
                'id',
                'name',
                'code',
                'uom_name',
                'maintain_stock',
                'is_service',
                'is_retail',
                'sales_price',
                'description'
            )->where('outlet_id', $req->outlet_id)
                ->orderBy('name', 'ASC')
                ->get();
            foreach ($data as $value) {
                array_push($result, [
                    $value->name,
                    $value->code,
                    $value->uom_name,
                    $value->maintain_stock == 1 ? "Ya" : "Tidak",
                    $value->is_service == 1 ? "Ya" : "Tidak",
                    $value->is_retail == 1 ? "Ya" : "Tidak",
                    $value->sales_price,
                    $value->description
                ]);
            }
        }
        // response
        return response()->json($result);
    }

    public function fetchName(Request $req)
    {
        $data = Product::select('id', 'name')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json($data);
    }

    public function fetch(Request $req)
    {
        $whereArr = [
            ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['products.selling_type_id', 1],
            ['products.is_sales', 1],
        ];
        // filter category
        if ($req->has('categoryId') && $req->categoryId != '') {
            if ($req->categoryId == 'favourite')
                array_push($whereArr, ['products.rate', '>=', 3]);
            if ($req->categoryId != 'all' && $req->categoryId != 'favourite')
                array_push($whereArr, ['products.product_category_id', $req->categoryId]);
        }
        $data = new Product;
        $data = $data->selectImportant()
            ->where($whereArr);
        // search
        if ($req->has('search') && $req->search != "") {
            $data = $data->where(function ($query) use ($req) {
                $query->where('products.name', 'like', "%$req->search%")
                    ->orWhere('products.code', 'like', "%$req->search%");
            });
        }
        // $data = $data->orderBy('products.created_at', 'DESC');
        if ($req->filled('sort_by') && $req->filled('order_by') && $req->sort_by != 'created_at') {
            $data = $data->orderBy($req->sort_by, $req->order_by);
        } else if ($req->filled('sort_by') && $req->filled('order_by') && $req->sort_by == 'created_at') {
            $data = $data->orderBy('products.created_at', $req->order_by);
        } else {
            $data = $data->orderBy('products.created_at', 'DESC');
        }
        // get count
        $count = $data->count();
        // join & other sub queries
        $data = $data
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->join('product_x_product_material', 'products.id', '=', 'product_x_product_material.product_id')
            ->with([
                'promo:id,name,is_percent,amount,end_date',
                'productXProductVariances:id,product_id,product_variance_id,additional_price',
                'productXProductMaterials:id,product_id,product_material_id,quantity,total_unit_price,product_material_unit_id',
                'productXProductMaterials.productMaterial.inventory:id,product_material_id,quantity',
                'productXProductMaterials.productMaterialUnit:id,converted_stock'
            ])
            ->whereNull('product_x_product_material.deleted_at')
            ->whereNull('product_categories.deleted_at');
        // group by
        $data = $data->groupBy('products.id');
        // paginate data
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        // return response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    public function fetchMaster(Request $req)
    {
        $data = new Product;
        $data = $data->selectImportant()
            ->with(
                'contentProductBundle:id,parent_product_id,content_product_id,content_product_name,quantity',
                'productCategory:id,name',
            )->where('outlet_id', $req->outlet_id);
        if ($req->has('search') && $req->search != '')
            $data = $data->where(function ($query) use ($req) {
                $query->where('products.name', 'like', "%$req->search%")
                    ->orWhere('products.code', 'like', "%$req->search%");
            });
        if ($req->has('category_id') && $req->category_id != '') {
            $categoryIds = json_decode($req->category_id, true);
            if (count($categoryIds) > 0)
                $data = $data->whereIn('products.product_category_id', $categoryIds);
        }
        $data = $data->orderBy('products.created_at', 'DESC')
            ->orderBy('products.rate', 'DESC');
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        $data->each(function ($item) {
            $item->setAppends([]);
        });
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    public function getDetailedData($id)
    {
        $data = Product::find($id);
        if (!$data)
            return response()->make('', 204);
        $selectedProductId = [];
        $selectedBundle = [];
        foreach ($data->parentProductBundle as $index => $value) {
            $contentProduct = $value->contentProduct;
            array_push($selectedProductId, $value->content_product_id);
            array_push($selectedBundle, [
                'id' => $value->content_product_id,
                'number' => $index + 1,
                'image' => $contentProduct->image,
                'sales_price' => $contentProduct->sales_price,
                'name' => $value->content_product_name,
                'qty' => "$value->quantity Pcs",
            ]);
        }
        $productXProductMaterial = $data->productXProductMaterials->first();
        $productMaterial = $productXProductMaterial ? $productXProductMaterial->productMaterial : null;
        $data->selected_product_id = $selectedProductId;
        $data->selected_bundle = $selectedBundle;
        $data->expired_date = $productMaterial->expired_date ?? null;
        $data->unit_price = $productMaterial->inventory->unit_price ?? 0;
        $data->product_category_name = $data->productCategory->name ?? '';
        $data->is_category_deleted = $data->productCategory->trashed();
        $data->promo_name = $data->promo->name ?? '';
        $data->is_bundle_content = $data->contentProductBundle == null ? 0 : 1;
        // response
        return response()->json($data, 200);
    }

    public function getDetailedDataNew($id)
    {
        $data = new ProductSimple;
        $data = $data
            ->selectImportant()
            ->with(
                'productMaterial.inventory:product_material_id,unit_price',
                'productMaterial:product_materials.id,product_materials.expired_date',
                'promo:id,name',
                'productCategory:id,name'
            )
            ->find($id);
        if (!$data)
            return response()->make('', 204);
        $selectedProductId = [];
        $selectedBundle = [];
        $parentBundle = ProductXBundle::select(
            'id',
            'content_product_id',
            'content_product_name',
            'quantity'
        )->where('parent_product_id', $id)->get();
        $contentBundles = Product::select('id', 'image', 'sales_price')->whereIn('id', $parentBundle->pluck('content_product_id'))->get();
        $isBundleContent = ProductXBundle::selectRaw('COUNT(id) as count')->where('content_product_id', $id)->first()->count;
        foreach ($parentBundle as $index => $value) {
            $contentBundle = $contentBundles->find($value->content_product_id);
            array_push($selectedProductId, $value->content_product_id);
            array_push($selectedBundle, [
                'id' => $value->content_product_id,
                'number' => $index + 1,
                'image' => $contentBundle->image,
                'name' => $value->content_product_name,
                'sales_price' => $contentBundle->sales_price,
                'qty' => "$value->quantity Pcs",
            ]);
        }
        $unitPrice = $data->productXProductMaterials->sum('total_unit_price');
        $productMaterial = $data->productMaterial;
        $data->selected_product_id = $selectedProductId;
        $data->selected_bundle = $selectedBundle;
        $data->expired_date = $productMaterial->expired_date ?? null;
        $data->unit_price = $unitPrice;
        $data->product_category_name = $data->productCategory->name ?? '';
        $data->is_category_deleted = $data->productCategory->trashed();
        $data->promo_name = $data->promo->name ?? '';
        $data->is_bundle_content = $isBundleContent > 0 ? 1 : 0;
        // response
        return response()->json($data, 200);
    }

    public function get(Request $req, $id)
    {
        $data = new Product;
        $data = $data->selectImportant()->find($id);
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }

    public function getAllForUpdateAll(Request $req)
    {
        $data = new Product;
        $data = $data = $data->selectImportant()->with(
            'productCategory:id,name'
        )
            ->select(
                'id',
                'name',
                'sales_price',
                'uom_name',
                'product_category_id',
                'code',
                'brand_name',
                'maintain_stock',
                'allow_quote_price',
                'allow_quote_quantity',
            )->where('outlet_id', $req->outlet_id)->get();
        if (!$data)
            return response()->make('', 204);

        $data = $data->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'sales_price' => intval($item->sales_price),
                'uom_name' => $item->uom_name,
                'code' => $item->code,
                'brand_name' => $item->brand_name,
                'maintain_stock' => $item->maintain_stock == 0 ? "tidak" : "ya",
                'allow_quote_price' => $item->allow_quote_price == 0 ? "tidak" : "ya",
                'allow_quote_quantity' => $item->allow_quote_quantity == 0 ? "tidak" : "ya",
                'product_category_name' => $item->productCategory ? $item->productCategory->name : null,
            ];
        });
        // response
        return response()->json($data);
    }

    public function getByIds(Request $req, $ids)
    {
        $data = new Product;
        $data = $data = $data->selectImportant()->with(
            'productCategory:id,name'
        )
            ->select(
                'id',
                'name',
                'sales_price',
                'uom_name',
                'product_category_id',
                'code',
                'brand_name',
                'maintain_stock',
                'allow_quote_price',
                'allow_quote_quantity',
            )->whereIn('id', explode(",", $ids))->get();
        if (!$data)
            return response()->make('', 204);

        // $data = $data->makeHidden([
        //     'stock',
        //     'manage_stock',
        //     'is_expired',
        //     'expired_date',
        //     'is_promo_expired',
        //     'has_commission',
        //     'product_category',
        //     'product_category_id'
        // ]);
        $data = $data->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'sales_price' => intval($item->sales_price),
                'uom_name' => $item->uom_name,
                'code' => $item->code,
                'brand_name' => $item->brand_name,
                'maintain_stock' => $item->maintain_stock == 0 ? "tidak" : "ya",
                'allow_quote_price' => $item->allow_quote_price == 0 ? "tidak" : "ya",
                'allow_quote_quantity' => $item->allow_quote_quantity == 0 ? "tidak" : "ya",
                'product_category_name' => $item->productCategory ? $item->productCategory->name : null,
            ];
        });
        // response
        return response()->json($data);
    }

    public function getByBarcode(Request $req, $barcode)
    {
        $data = new Product;
        $data = $data->selectImportant()
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->join('product_x_product_material', 'products.id', '=', 'product_x_product_material.product_id')
            ->with(
                'promo:id,name,is_percent,amount,end_date',
                'productXProductVariances:id,product_id,product_variance_id,additional_price',
                'productXProductMaterials:id,product_id,product_material_id,quantity,total_unit_price',
            )
            ->where([
                ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['products.code', $barcode]
            ])
            ->groupBy('products.id')
            ->first();
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }

    public function store(ProductRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $product = new Product();
            $filePath = $this->defaultFilePath;
            if ($req->hasFile('product_image')) {
                $image = $req->file('product_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->orientate();
                $compressedImg->stream('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/product/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
            }
            $product->outlet_id = $req->outlet_id;
            $product->selling_type_id = 1;
            $product->is_service = $req->has('type') ? $req->type : 0;
            $product->uom_id = $req->uom_id;
            $product->uom_name = $req->uom_name;
            $product->product_category_id = $req->product_category_id;
            $product->code = $req->has('code') ? $req->code : '';
            $product->brand_name = $req->has('brand_name') ? $req->brand_name : '';
            $product->name = $req->name;
            $product->image = $filePath;
            $product->is_sales = 1;
            $product->is_retail = 1;
            $product->is_bundle = $req->has('is_bundle') ? $req->is_bundle : 0;
            $product->allow_quote_price = $req->has('allow_quote_price') ? $req->allow_quote_price : 0;
            $product->allow_quote_quantity = $req->has('allow_quote_quantity') ? $req->allow_quote_quantity : 0;
            $maintain_stock = $req->has('maintain_stock') ? $req->maintain_stock : 0;
            if ($product->is_bundle == 1) {
                $bundleData = json_decode($req->bundle_data, true);
                foreach ($bundleData as $value) {
                    $contentProduct = Product::select('id', 'maintain_stock')->find($value['id']);
                    if ($contentProduct && $contentProduct->maintain_stock == 1) {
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
                $material->uom_id = $product->uom_id;
                $material->is_bundle = $product->is_bundle;
                $material->is_retail = $product->is_retail;
                $material->name = $req->name;
                $material->description = $req->description;
                $material->expired_date = $req->has('expired_date') && $req->expired_date != "" ? $req->expired_date : null;
                $material->save();
                // Insert Inventory
                $inventory = new Inventory();
                $inventory->outlet_id = $req->outlet_id;
                $inventory->uom_id = $product->uom_id;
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
                $bundleData = json_decode($req->bundle_data, true);
                foreach ($bundleData as $data) {
                    $productXBundle = new ProductXBundle();
                    $productXBundle->outlet_id = $req->outlet_id;
                    $productXBundle->parent_product_id = $product->id;
                    $productXBundle->content_product_id = $data['id'];
                    $productXBundle->content_product_name = $data['name'];
                    $productXBundle->quantity = explode(" ", $data['qty'])[0];
                    $productXBundle->save();
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Produk!',
                'id' => $product->id
            ]);
        });
    }

    public function copy(ProductRequest $req)
    {

        return DB::transaction(function () use ($req) {
            $productSample = Product::find($req->sample_product_id);
            if (!$productSample)
                return response()->make('', 204);

            $product = new Product();
            $filePath = $productSample->image;
            if ($req->hasFile('product_image')) {
                $image = $req->file('product_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->resize(null, 211, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->encode('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/product/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
            }
            $product->outlet_id = $req->outlet_id;
            $product->selling_type_id = 1;
            $product->is_service = $req->has('type') ? $req->type : 0;
            $product->uom_id = $req->uom_id;
            $product->uom_name = $req->uom_name;
            $product->product_category_id = $req->product_category_id;
            $product->code = $req->has('code') ? $req->code : '';
            $product->brand_name = $req->has('brand_name') ? $req->brand_name : '';
            $product->name = $req->name;
            $product->image = $filePath;
            $product->is_sales = 1;
            $product->is_retail = 1;
            $product->is_bundle = $req->has('is_bundle') ? $req->is_bundle : 0;
            $product->allow_quote_price = $req->has('allow_quote_price') ? $req->allow_quote_price : 0;
            $product->allow_quote_quantity = $req->has('allow_quote_quantity') ? $req->allow_quote_quantity : 0;
            $maintain_stock = $req->has('maintain_stock') ? $req->maintain_stock : 0;
            if ($product->is_bundle == 1) {
                $bundleData = json_decode($req->bundle_data, true);
                foreach ($bundleData as $value) {
                    $contentProduct = Product::select('id', 'maintain_stock')->find($value['id']);
                    if ($contentProduct && $contentProduct->maintain_stock == 1) {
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
                $material->uom_id = $product->uom_id;
                $material->is_bundle = $product->is_bundle;
                $material->is_retail = $product->is_retail;
                $material->name = $req->name;
                $material->description = $req->description;
                $material->expired_date = $req->has('expired_date') && $req->expired_date != "" ? $req->expired_date : null;
                $material->save();
                // Insert Inventory
                $inventory = new Inventory();
                $inventory->outlet_id = $req->outlet_id;
                $inventory->uom_id = $product->uom_id;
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
                $bundleData = json_decode($req->bundle_data, true);
                foreach ($bundleData as $data) {
                    $productXBundle = new ProductXBundle();
                    $productXBundle->outlet_id = $req->outlet_id;
                    $productXBundle->parent_product_id = $product->id;
                    $productXBundle->content_product_id = $data['id'];
                    $productXBundle->content_product_name = $data['name'];
                    $productXBundle->quantity = explode(" ", $data['qty'])[0];
                    $productXBundle->save();
                }
            }

            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menduplikat Produk!',
                'id' => $product->id
            ]);
        });
    }

    public function newImport(ImportProductRequest $req)
    {
        $file = $req->file('file');
        if ($file) {
            $result = ProductHelper::validateExcel($req);
            if (!empty($result['errors']))
                return response()->json($result['errors'], 422);
            $rows = $result['rows'];
            // find similar categories
            $categories = collect($rows)->groupBy('kategori')->keys();
            $findCategories = ProductCategory::select('id', 'name')
                ->where('outlet_id', $req->outlet_id)
                ->where(function ($query) use ($categories) {
                    foreach ($categories as $index => $category) {
                        if ($index == 0) $query->whereRaw("LOWER(TRIM(name)) = ?", [$category]);
                        else $query->orWhereRaw("LOWER(TRIM(name)) = ?", [$category]);
                    }
                })
                ->orderBy('name')
                ->get();
            // find similar uoms
            $uoms = collect($rows)->groupBy('satuan')->keys();
            $findUoms = Uom::select('id', 'name', 'description')
                ->where(function ($query) use ($uoms) {
                    foreach ($uoms as $index => $uom) {
                        if ($index == 0)
                            $query->whereRaw("LOWER(TRIM(name)) = ?", [$uom])
                                ->orWhereRaw("LOWER(TRIM(description)) = ?", [$uom]);
                        else
                            $query->orWhereRaw("LOWER(TRIM(name)) = ?", [$uom])
                                ->orWhereRaw("LOWER(TRIM(description)) = ?", [$uom]);
                    }
                })
                ->orderBy('name')
                ->get();
            \Log::info("sampai sebelum $ productCategories");
            $productCategoryIds = DB::transaction(function () use ($findCategories, $categories, $req) {
                // insert categories
                $newCategories = [];
                if (count($findCategories) > 0) {
                    $categories->diff($findCategories->pluck('name'))->map(function ($item) use (&$newCategories, $req) {
                        array_push($newCategories, [
                            'name' => $item,
                            'outlet_id' => $req->outlet_id,
                            'description' => 'ditambahkan melalui import file',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ]);
                    });
                } else {
                    foreach ($categories as $category) {
                        array_push($newCategories, [
                            'name' => $category,
                            'outlet_id' => $req->outlet_id,
                            'description' => 'ditambahkan melalui import file',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ]);
                    }
                }
                ProductCategory::insert($newCategories);
                return ProductCategory::select('id', 'name')
                    ->where('outlet_id', $req->outlet_id)
                    ->orderBy('id', 'desc')
                    ->limit(count($categories))
                    ->get()
                    ->sortBy('id');
            });
            \Log::info("sampai sebelum return DB transaction");
            return DB::transaction(function () use ($rows, $findCategories, $productCategoryIds, $findUoms, $req) {
                $newProducts = [];
                foreach ($rows as $row) {
                    $isMaintainStock = 0;
                    $allowQuotePrice = 0;
                    $allowQuoteQuantity = 0;
                    if (array_key_exists('aktifkan_atur_stok', $row) && $row['aktifkan_atur_stok'] == "ya")
                        $isMaintainStock = 1;
                    if (array_key_exists('izinkan_edit_harga_saat_transaksi_kasir', $row) && $row['izinkan_edit_harga_saat_transaksi_kasir'] == "ya")
                        $allowQuotePrice = 1;
                    if (array_key_exists('izinkan_pembelian_dengan_kuantitas_pecahan', $row) && $row['izinkan_pembelian_dengan_kuantitas_pecahan'] == "ya")
                        $allowQuoteQuantity = 1;

                    $sanitizedPrice = preg_replace('/[^0-9]/', '', $row['harga_jual']);
                    if ($sanitizedPrice == '') $sanitizedPrice = 0;
                    $productCategory = $findCategories->first(function ($item) use ($row) {
                        return strtolower(trim($item['name'])) == strtolower(trim($row['kategori']));
                    });
                    $newProductCategory = $productCategoryIds->first(function ($item) use ($row) {
                        return $item['name'] == $row['kategori'];
                    });
                    $uom = $findUoms->first(function ($item) use ($row) {
                        return ($item['name'] == $row['satuan'] || $item['description'] == $row['satuan']);
                    });
                    \Log::info("sampai sebelum return array push newproducts");
                    array_push($newProducts, [
                        'name' => $row['nama'],
                        'outlet_id' => $req->outlet_id,
                        'product_category_id' => $productCategory->id ?? $newProductCategory->id,
                        'sales_price' => $sanitizedPrice,
                        'image' => $this->defaultFilePath,
                        'code' => array_key_exists('barcode', $row) ? $row['barcode'] : '',
                        'is_service' => 0,
                        'uom_id' => $uom->id ?? Constant::$UOM_ID,
                        'uom_name' => $uom->name ?? Constant::$UOM_NAME,
                        'selling_type_id' => 1,
                        'is_sales' => 1,
                        'is_bundle' => 0,
                        'is_retail' => 1,
                        'maintain_stock' => $isMaintainStock,
                        'allow_quote_price' => $allowQuotePrice,
                        'allow_quote_quantity' => $allowQuoteQuantity,
                        'description' => 'ditambahkan melalui import file',
                        'brand_name' => array_key_exists('merk', $row) ? $row['merk'] : '',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]);
                }
                \Log::info("sampai sebelum product simple insert");
                // insert products
                ProductSimple::insert($newProducts);
                $productIds = ProductSimple::select('id', 'name', 'uom_id')
                    ->where('outlet_id', $req->outlet_id)
                    ->orderBy('id', 'desc')
                    ->limit(count($rows))
                    ->lockForUpdate()
                    ->get()
                    ->sortBy('id');
                $productIds = array_values($productIds->toArray());
                $newMaterials = [];
                \Log::info("sampai sebelum foreach materials");
                foreach ($rows as $index => $row) {
                    array_push($newMaterials, [
                        'outlet_id' => $req->outlet_id,
                        'uom_id' => $productIds[$index]['uom_id'],
                        'is_bundle' => 0,
                        'is_retail' => 1,
                        'name' => $row['nama'],
                        'description' => 'ditambahkan melalui import file',
                        'expired_date' => null,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]);
                }
                \Log::info("sampai sebelum insert materials");
                // insert product_materials
                ProductMaterial::insert($newMaterials);
                $productMaterialIds = ProductMaterial::select('id', 'name')
                    ->where('outlet_id', $req->outlet_id)
                    ->orderBy('id', 'desc')
                    ->limit(count($rows))
                    ->lockForUpdate()
                    ->get()
                    ->sortBy('id');
                \Log::info("get product materials ids");
                $productMaterialIds = array_values($productMaterialIds->toArray());
                $newInventories = [];
                \Log::info("sampai sebeleum foreach inventories");
                foreach ($rows as $index => $row) {
                    $sanitizedHpp = array_key_exists('hpp', $row) ? preg_replace('/[^0-9]/', '', $row['hpp']) : '';
                    if ($sanitizedHpp == '') $sanitizedHpp = 0;
                    array_push($newInventories, [
                        'outlet_id' => $req->outlet_id,
                        'uom_id' => $productIds[$index]['uom_id'],
                        'product_material_id' => $productMaterialIds[$index]['id'],
                        'unit_price' => $sanitizedHpp,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]);
                }
                \Log::info("sampai sebeleum insert inventories");
                // insert inventories
                Inventory::insert($newInventories);
                $inventoryIds = Inventory::select('id', 'unit_price')
                    ->where('outlet_id', $req->outlet_id)
                    ->orderBy('id', 'desc')
                    ->limit(count($rows))
                    ->lockForUpdate()
                    ->get()
                    ->sortBy('id');
                $inventoryIds = array_values($inventoryIds->toArray());
                $newProductXProductMaterial = [];
                foreach ($rows as $index => $row) {
                    array_push($newProductXProductMaterial, [
                        'outlet_id' => $req->outlet_id,
                        'product_id' => $productIds[$index]['id'],
                        'product_material_id' => $productMaterialIds[$index]['id'],
                        'quantity' => 1,
                        'total_unit_price' => $inventoryIds[$index]['unit_price'],
                    ]);
                }
                ProductXProductMaterial::insert($newProductXProductMaterial);
                \Log::info("sampai new po");
                $newPo = [];
                foreach ($rows as $index2 => $row) {
                    if (array_key_exists('aktifkan_atur_stok', $row) && $row['aktifkan_atur_stok'] == "ya" && array_key_exists('quantity', $row) && $row['quantity'] != '') {
                        $sanitizedHpp = array_key_exists('hpp', $row) ? preg_replace('/[^0-9]/', '', $row['hpp']) : '';
                        if ($sanitizedHpp == '') $sanitizedHpp = 0;
                        array_push($newPo, [
                            'outlet_id' => $req->outlet_id,
                            'product_material_id' => $productMaterialIds[$index2]['id'],
                            'payment_method_id' => 0,
                            'supplier_id' => null,
                            'is_consignment' => 0,
                            'po_number' => '',
                            'po_date' => Carbon::now()->format('Y-m-d'),
                            'quantity' => $row['quantity'],
                            'total_amount' => $row['quantity'] * $sanitizedHpp,
                            'unit_price' => $sanitizedHpp,
                            'description' => '',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ]);
                    }
                }

                \Log::info("sampai sebelum insert po");
                if (count($newPo) > 0) {
                    Po::insert($newPo);
                    // $poIds = Po::select('id', 'product_material_id', 'quantity', 'unit_price')->where('outlet_id', $req->outlet_id)
                    //     ->orderBy('id', 'desc')
                    //     ->limit(count($rows))
                    //     ->lockForUpdate()
                    //     ->get()
                    //     ->sortBy('id');
                    $poIds = Po::select('id', 'product_material_id', 'quantity', 'unit_price')
                        ->where('outlet_id', $req->outlet_id)
                        ->orderBy('id', 'desc')
                        ->limit(count($rows))
                        ->lockForUpdate()
                        ->get()
                        ->sortBy('id')
                        ->values();
                    \Log::info("sampai setelah poids", ['poIds' => $poIds]);
                    $newStockJournal = [];
                    // foreach ($rows as $index => $row) {
                    //     \Log::info("sampai sebelum push stock journal", ['index' => $index]);
                    //     array_push($newStockJournal, [
                    //         'outlet_id' => $req->outlet_id,
                    //         'product_material_id' => $poIds[$index]['product_material_id'],
                    //         'source_ref' => 0,
                    //         'reference_id' => $poIds[$index]['id'],
                    //         'quantity' => $poIds[$index]['quantity'],
                    //         'unit_price' => $poIds[$index]['unit_price'],
                    //         'description' => 'Pembelian',
                    //         'in_out' => 0,
                    //         'transaction_date' => Carbon::now(),
                    //         'created_at' => Carbon::now(),
                    //         'updated_at' => Carbon::now()
                    //     ]);
                    // }
                    foreach ($poIds as $po) { // Loop poIds saja yang sudah pasti ada
                        array_push($newStockJournal, [
                            'outlet_id' => $req->outlet_id,
                            'product_material_id' => $po->product_material_id,
                            'source_ref' => 0,
                            'reference_id' => $po->id,
                            'quantity' => $po->quantity,
                            'unit_price' => $po->unit_price,
                            'description' => 'Pembelian',
                            'in_out' => 0,
                            'transaction_date' => Carbon::now(),
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ]);
                    }
                    \Log::info("sampai sebelum insert stock journal");
                    // Insert Stock Journal
                    $newStockJournal = StockJournal::insert($newStockJournal);
                }

                // foreach ($newPo as $index4 => $row) {
                //     if (array_key_exists('aktifkan_atur_stok', $row) && $row['aktifkan_atur_stok'] == "ya" && array_key_exists('quantity', $row) && $row['quantity'] != '') {
                //         $productMaterialId = $poIds[$index4]['product_material_id'];
                //         $unitPrice = $poIds[$index4]['unit_price'];

                //         // Update inventory
                //         DB::statement("UPDATE inventories SET unit_price = ? WHERE product_material_id = ?", [$unitPrice, $productMaterialId]);

                //         // Update product_x_product_material
                //         DB::statement("
                //                 UPDATE product_x_product_material
                //                 SET total_unit_price = quantity * ?
                //                 WHERE product_material_id = ?
                //             ", [$unitPrice, $productMaterialId]);
                //     }
                // }

                return response()->json([]);
            });
        }
    }

    public function import(ImportProductRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $file = $req->file('file');
            if ($file) {
                try {
                    Excel::import(new ProductsImport($req->outlet_id, $this->defaultFilePath), $file);
                } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                    $failures = $e->failures();
                    $error = [];
                    foreach ($failures as $failure) {
                        $row = $failure->row();
                        $key = $failure->attribute();
                        $value = $failure->errors();
                        $error[$key] = $value;
                        $error['row'] = $row;
                        $error['column_name'] = $key;
                    }
                    return response()->json($error, 422);
                }
                // response
                return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil Menambah Produk!',
                ]);
            }
        });
    }

    public function importUpdate(ImportProductRequest $req)
    {
        $file = $req->file('file');
        if ($file) {
            $result = ProductHelper::validateUpdateExcel($req);
            if (!empty($result['errors']))
                return response()->json($result['errors'], 422);
            $rows = $result['rows'];
            // find similar categories
            $categories = collect($rows)->groupBy('kategori')->keys();
            $findCategories = ProductCategory::select('id', 'name')
                ->where('outlet_id', $req->outlet_id)
                ->where(function ($query) use ($categories) {
                    foreach ($categories as $index => $category) {
                        if ($index == 0) $query->whereRaw("LOWER(TRIM(name)) = ?", [$category]);
                        else $query->orWhereRaw("LOWER(TRIM(name)) = ?", [$category]);
                    }
                })
                ->orderBy('name')
                ->get();
            // find similar uoms
            $uoms = collect($rows)->groupBy('satuan')->keys();
            $findUoms = Uom::select('id', 'name', 'description')
                ->where(function ($query) use ($uoms) {
                    foreach ($uoms as $index => $uom) {
                        if ($index == 0)
                            $query->whereRaw("LOWER(TRIM(name)) = ?", [$uom])
                                ->orWhereRaw("LOWER(TRIM(description)) = ?", [$uom]);
                        else
                            $query->orWhereRaw("LOWER(TRIM(name)) = ?", [$uom])
                                ->orWhereRaw("LOWER(TRIM(description)) = ?", [$uom]);
                    }
                })
                ->orderBy('name')
                ->get();
            $productCategoryIds = DB::transaction(function () use ($findCategories, $categories, $req) {
                // insert categories
                $newCategories = [];
                if (count($findCategories) > 0) {
                    $categories->diff($findCategories->pluck('name'))->map(function ($item) use (&$newCategories, $req) {
                        array_push($newCategories, [
                            'name' => $item,
                            'outlet_id' => $req->outlet_id,
                            'description' => 'ditambahkan melalui import file',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ]);
                    });
                } else {
                    foreach ($categories as $category) {
                        array_push($newCategories, [
                            'name' => $category,
                            'outlet_id' => $req->outlet_id,
                            'description' => 'ditambahkan melalui import file',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ]);
                    }
                }
                ProductCategory::insert($newCategories);
                return ProductCategory::select('id', 'name')
                    ->where('outlet_id', $req->outlet_id)
                    ->orderBy('id', 'desc')
                    ->limit(count($categories))
                    ->get()
                    ->sortBy('id');
            });

            return DB::transaction(function () use ($rows, $findCategories, $productCategoryIds, $findUoms, $req) {
                foreach ($rows as $row) {
                    $isMaintainStock   = (isset($row['aktifkan_atur_stok']) && strtolower($row['aktifkan_atur_stok']) === "ya") ? 1 : 0;
                    $allowQuotePrice   = (isset($row['izinkan_edit_harga_saat_transaksi_kasir']) && strtolower($row['izinkan_edit_harga_saat_transaksi_kasir']) === "ya") ? 1 : 0;
                    $allowQuoteQuantity = (isset($row['izinkan_pembelian_dengan_kuantitas_pecahan']) && strtolower($row['izinkan_pembelian_dengan_kuantitas_pecahan']) === "ya") ? 1 : 0;

                    $sanitizedPrice = preg_replace('/[^0-9]/', '', $row['harga_jual'] ?? '');
                    $sanitizedPrice = $sanitizedPrice !== '' ? $sanitizedPrice : 0;

                    $productCategory = $findCategories->first(function ($item) use ($row) {
                        return strtolower(trim($item['name'])) == strtolower(trim($row['kategori'] ?? ''));
                    });
                    $newProductCategory = $productCategoryIds->first(function ($item) use ($row) {
                        return $item['name'] == ($row['kategori'] ?? '');
                    });

                    $uom = $findUoms->first(function ($item) use ($row) {
                        $satuan = strtolower($row['satuan'] ?? '');
                        return (strtolower($item['name']) == $satuan || strtolower($item['description']) == $satuan);
                    });

                    // Ambil product
                    $product = Product::where('id', $row['id'] ?? null)
                        ->where('outlet_id', $req->outlet_id)
                        ->first();

                    if ($product) {
                        $product->update([
                            'name'                => $row['nama'] ?? '',
                            'outlet_id'           => $req->outlet_id,
                            'product_category_id' => $productCategory->id ?? $newProductCategory->id ?? null,
                            'sales_price'         => $sanitizedPrice,
                            'code'                => $row['barcode'] ?? '',
                            'uom_id'              => $uom->id ?? Constant::$UOM_ID,
                            'uom_name'            => $uom->name ?? Constant::$UOM_NAME,
                            'selling_type_id'     => 1,
                            'is_sales'            => 1,
                            'maintain_stock'      => $isMaintainStock,
                            'allow_quote_price'   => $allowQuotePrice,
                            'allow_quote_quantity' => $allowQuoteQuantity,
                            'description'         => 'ditambahkan melalui import file',
                            'brand_name'          => $row['merk'] ?? '',
                            'updated_at'          => Carbon::now(),
                        ]);


                        // Hanya lanjut kalau product retail
                        if ($product['is_retail'] == 1) {
                            $unitPrice = preg_replace('/[^0-9]/', '', $row['hpp'] ?? $sanitizedPrice);

                            $productXProductMaterial = ProductXProductMaterial::where('product_id', $product['id'])->first();
                            if ($productXProductMaterial) {
                                $productXProductMaterial->total_unit_price = $unitPrice;
                                $productXProductMaterial->save();

                                $material = ProductMaterial::find($productXProductMaterial->product_material_id);
                                if ($material) {
                                    $material->is_bundle    = $product['is_bundle'];
                                    $material->is_retail    = $product['is_retail'];
                                    $material->name         = $row['nama'] ?? $material->name;
                                    // $material->description  = $row['deskripsi'] ?? $material->description;
                                    // $material->expired_date = ($req->has('expired_date') && $req->expired_date != "") ? $req->expired_date : null;
                                    $material->save();

                                    $inventory = Inventory::where('product_material_id', $material->id)->first();
                                    if ($inventory) {
                                        $inventory->unit_price = $unitPrice;
                                        $inventory->save();
                                    }
                                }
                            }
                        }
                    }
                }
                return response()->json([]);
            });
        }
    }

    public function update(ProductRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $product = Product::find($id);
            if (!$product)
                return response()->make('', 204);
            if ($req->hasFile('product_image')) {
                // delete old image
                if ($product->image !== $this->defaultFilePath) {
                    if (Storage::disk('s3')->exists($product->image)) {
                        Storage::disk('s3')->delete($product->image);
                    }
                }
                $image = $req->file('product_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->orientate();
                $compressedImg->resize(800, 600, function ($constraint) {
                    $constraint->upsize();
                    $constraint->aspectRatio();
                });
                $compressedImg->stream('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/product/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
                $product->image = $filePath;
            }
            $product->outlet_id = $req->outlet_id;
            $product->uom_id = $req->uom_id;
            $product->uom_name = $req->uom_name;
            $product->is_service = $req->has('type') ? $req->type : 0;
            $product->product_category_id = $req->product_category_id;
            $product->code = $req->has('code') ? $req->code : '';
            $product->brand_name = $req->has('brand_name') ? $req->brand_name : '';
            $product->name = $req->name;
            // $product->is_bundle = $req->has('is_bundle') ? $req->is_bundle : $product->is_bundle;
            $product->allow_quote_price = $req->has('allow_quote_price') ? $req->allow_quote_price : $product->allow_quote_price;
            $product->allow_quote_quantity = $req->has('allow_quote_quantity') ? $req->allow_quote_quantity : $product->allow_quote_quantity;
            $maintain_stock = $req->has('maintain_stock') ? $req->maintain_stock : 0;
            if ($product->is_bundle == 1) {
                $bundleData = json_decode($req->bundle_data, true);
                foreach ($bundleData as $value) {
                    $contentProduct = Product::select('id', 'maintain_stock')->find($value['id']);
                    if ($contentProduct && $contentProduct->maintain_stock == 1) {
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
                $material->expired_date = $req->has('expired_date') && $req->expired_date != "" ? $req->expired_date : null;
                $material->save();
                // Update Inventory
                $inventory = Inventory::where('product_material_id', $material->id)->first();
                $inventory->unit_price = $unitPrice;
                $inventory->save();
            }
            // Update Parent Product Bundle
            if ($product->contentProductBundle) {
                if ($product->contentProductBundle->parentProduct) {
                    $parentProduct = Product::find($product->contentProductBundle->parentProduct->id);
                    if ($parentProduct->maintain_stock == 0) {
                        $parentProduct->maintain_stock = $product->maintain_stock;
                    }
                    $parentProduct->save();
                }
            }
            // Delete Old ProductXBundle
            ProductXBundle::where('parent_product_id', $id)->delete();
            if ($product->is_bundle == 1) {
                // Insert ProductXBundle
                $bundleData = json_decode($req->bundle_data, true);
                foreach ($bundleData as $data) {
                    $productXBundle = new ProductXBundle();
                    $productXBundle->outlet_id = $req->outlet_id;
                    $productXBundle->parent_product_id = $product->id;
                    $productXBundle->content_product_id = $data['id'];
                    $productXBundle->content_product_name = $data['name'];
                    $productXBundle->quantity = explode(" ", $data['qty'])[0];
                    $productXBundle->save();
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Produk!',
                'id' => $product->id
            ]);
        });
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $product = Product::find($id);
            if (!$product)
                return response()->make('', 204);
            $productXProductMaterial = ProductXProductMaterial::where('product_id', $id);
            // delete image
            if ($product->image != $this->defaultFilePath) {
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
                ProductXBundle::where('parent_product_id', $product->id)->delete();
            }
            // delete variant relation
            $productXVariant = ProductXProductVariance::where('product_id', $id);
            if ($productXVariant->count() != 0)
                $productXVariant->delete();
            // delete material relation
            if ($productXProductMaterial->count() != 0) {
                $productXProductMaterial->forceDelete();
            }
            // delete commission x product
            CommissionXProduct::where('product_id', $id)->delete();
            // delete product
            $product->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Produk'
            ]);
        });
    }

    public function fetchNonBundle(Request $req)
    {
        $data = Product::select('id', 'product_category_id', 'image', 'name', 'sales_price')
            ->where('outlet_id', $req->outlet_id)
            ->with('productCategory:id,name');
        if ($req->has('except_ids') && $req->except_ids != '') {
            $exceptIds = json_decode($req->except_ids, true);
            if (count($exceptIds) > 0)
                $data = $data->whereNotIn('id', $exceptIds);
        }
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'like', "%$req->search%");
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('created_at', 'DESC')
                ->orderBy('name', 'ASC')
                ->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->orderBy('created_at', 'DESC')
                ->orderBy('name', 'ASC')
                ->get();
        }
        $data->each(function ($item) {
            $item->setAppends([]);
        });
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    public function getDataTableNonBundle(Request $req)
    {
        $data = Product::with('productCategory:id,name')
            ->select('products.*')
            ->where([
                ['products.is_bundle', 0],
                ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ]);
        if ($req->has('excepts') && $req->excepts != '')
            $data = $data->whereNotIn('products.id', $req->excepts);
        if (!$req->has('order'))
            $data = $data->orderBy('products.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('sales_price', function ($data) {
                return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
            })
            ->addColumn('has_varian', function ($data) {
                return json_encode($data->productXProductVariances);
            })
            ->make(true);
    }

    public function getDataTableByProductMaterialId(Request $req, $productMaterialId)
    {
        $data = Product::with('productCategory:id,name')
            ->select('products.*')
            ->whereHas('productXProductMaterials', function (Builder $query) use ($productMaterialId) {
                $query->where('product_material_id', $productMaterialId);
            });
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('sales_price', function ($data) {
                return 'Rp ' . number_format($data->sales_price);
            })
            ->make(true);
    }

    public function getHasProductMaterial(Request $req)
    {
        $data = Product::has('productCategory')
            ->with('productCategory:id,name')
            ->select('products.*')
            ->where([
                ['products.is_retail', 0],
                ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ]);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('sales_price', function ($data) {
                return 'Rp ' . number_format($data->sales_price);
            })
            ->addColumn('has_recipe', function (Product $data) {
                return $data->getDefaultMaterialCount() == 0 && $data->productXProductMaterials->count() != 0;
            })
            ->filterColumn('stock', function ($query, $keyword) {
                // Skip searching untuk stock
            })
            ->make(true);
    }

    public function getHasNoProductMaterial(Request $req)
    {
        $data = Product::has('productCategory')
            ->with('productCategory:id,name')
            ->select('products.*')
            ->where([
                ['products.is_retail', 1],
                ['products.maintain_stock', 1],
                ['products.is_bundle', 0],
                ['products.allow_quote_quantity', 0],
                ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ]);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('sales_price', function ($data) {
                return 'Rp ' . number_format($data->sales_price);
            })
            ->filterColumn('stock', function ($query, $keyword) {
                // Kosong -> biar tidak ikut di WHERE SQL
            })
            ->filterColumn('manage_stock', function ($query, $keyword) { })
            ->filterColumn('is_expired', function ($query, $keyword) {
                //
            })
            ->filterColumn('expired_date', function ($query, $keyword) {
                //
            })
            ->filterColumn('is_promo_expired', function ($query, $keyword) { })
            ->filterColumn('has_commission', function ($query, $keyword) {
                //
            })
            ->filterColumn('product_category_name', function ($query, $keyword) { })
            ->make(true);
    }

    public function activateRecipe(Request $req)
    {
        return DB::transaction(function () use ($req) {
            $products = json_decode($req->products_id, true);
            foreach ($products as $value) {
                $product = Product::find($value['id']);
                if ($product) {
                    $product->is_retail = 0;
                    $product->save();
                    ProductXProductMaterial::where('product_id', $value['id'])->delete();
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Produk!'
            ]);
        });
    }

    public function setAutomaticStock(Request $req)
    {
        return DB::transaction(function () use ($req) {
            $product = Product::find($req->product_id);
            if ($product) {
                $product->is_automatic_stock = $req->is_automatic_stock;
                $product->save();
            }

            $product_x_product_material = ProductXProductMaterial::where('outlet_id', $product->outlet_id)->where('product_id', $product->id)->orderBy('id', 'ASC')->withTrashed()->first();

            if (!$product_x_product_material)
                return response()->json([
                    'title' => 'error',
                    'message' => 'Data tidak ditemukan'
                ]);

            $produt_material = ProductMaterial::where('id', $product_x_product_material->product_material_id)->first();
            if ($produt_material) {
                $produt_material->is_automatic_stock = $req->is_automatic_stock;
                $produt_material->save();
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Status Stok!'
            ]);
        });
    }

    public function nonActivateRecipe(Request $req, $id)
    {
        return DB::transaction(function ($item) use ($req, $id) {
            $product = Product::find($id);
            if (!$product)
                return response()->make('', 204);
            $product->is_retail = 1;
            $product->is_automatic_stock = 0;
            $product->save();
            ProductXProductMaterial::where('product_id', $id)->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->onlyTrashed()->restore();
            ProductXProductMaterial::where('product_id', $id)->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->forceDelete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menonaktifkan Resep!'
            ]);
        });
    }

    public function bestSell(Request $req)
    {
        $data = Product::has('productXProductMaterials')->has('productCategory')->where([
            ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['selling_type_id', 1],
            ['is_sales', 1]
        ])
            ->join('order_details', 'order_details.product_id', '=', 'products.id')
            ->where('order_details.deleted_at', null)
            ->selectRaw('SUM(final_amount) as final_amount, SUM(quantity) as quantity,products.name')
            ->groupBy('products.id')
            ->orderBy('quantity', 'DESC')
            ->whereBetween('order_details.created_at', [Carbon::now()->subDays(30)->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])
            ->limit(10)
            ->get();
        return response()->json($data);
    }

    public function getProductXProductVariance(Request $req, $productId)
    {
        $data = ProductXProductVariance::with('productVariance:id,name')
            ->where('product_id', $productId)
            ->get()
            ->transform(function (ProductXProductVariance $item) {
                $item->variant_name = $item->productVariance->name ?? '';
                return $item;
            });
        // response
        return response()->json($data);
    }
}
