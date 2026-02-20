<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductXProductVarianceRequest;
use App\Http\Requests\UpdateProductVariancePriceRequest;
use App\Http\Resources\ProductXProductVarianceResource;
use App\Models\Product;
use App\Models\ProductXProductVariance;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductXProductVarianceController extends Controller
{

    // get by product id
    public function getByProductid(Request $req, $productId)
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

    public function fetchByProductId(Request $req, $productId)
    {
        $data = ProductXProductVariance::with('productVariance:id,name,variant_category_id')->where('product_id', $productId);
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else
            $data = $data->get();
        // $data = $data->transform(function (ProductXProductVariance $item) {
        //     $item->variant_name = $item->productVariance->name ?? '';
        //     return collect($item)->forget('product_variance');
        // });
        // response
        return response()->json([
            'total_row' => $count,
            'data' => ProductXProductVarianceResource::collection($data)
        ]);
    }

    // datatable by product id
    public function getDatatableByProductId(Request $req, $productId)
    {
        $data = ProductXProductVariance::with('productVariance:id,name')
            ->where([
                ['product_x_product_variance.product_id', $productId],
                ['product_x_product_variance.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ]);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('product_image', function (ProductXProductVariance $data) use ($req) {
                return $data->product->image ?? 'default-product.svg';
            })
            ->addColumn('product_name', function ($data) use ($req) {
                return $data->product->name ?? '';
            })
            ->make(true);
    }

    public function getByProductGroupedByCategory(Request $req, $productId)
    {
        $outletId = $req->outlet_id ?? 0;

        $data = ProductXProductVariance::with([
            'productVariance.variantCategory'
        ])
            ->where('product_id', $productId)
            ->where('outlet_id', $outletId)
            ->get();

        $grouped = $data->groupBy(function ($item) {
            return $item->productVariance->variantCategory->id ?? 0;
        });

        $result = $grouped->map(function ($items, $categoryId) use ($productId) {

            $firstItem = $items->first();
            $category = $firstItem->productVariance->variantCategory;

            return [
                'id' => $categoryId == 0 ? 0 : $category->id,
                'name' => $categoryId == 0
                    ? '-'
                    : $category->name,
                'product_variances' => $items->map(function ($item) use($productId) {
                    return [
                        'id' => $item->id,
                        'product_x_product_variance_id' => $item->id,
                        'product_variance_id' => $item->productVariance->id,
                        'product_variance_name' => $item->productVariance->name,
                        'additional_price' => $item->additional_price,
                        'product_id' => $productId
                    ];
                })->values()
            ];
        })->values();

        return response()->json($result);
    }

    // store
    public function store(ProductXProductVarianceRequest $req)
    {
        $data = new ProductXProductVariance;
        $data->outlet_id = $req->outlet_id;
        $data->product_id = $req->product_id;
        $data->product_variance_id = $req->product_variance_id;
        $data->additional_price = $req->additional_price;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!'
        ]);
    }

    // update additional price
    public function updateAdditionalPrice(UpdateProductVariancePriceRequest $req)
    {
        $data = ProductXProductVariance::where([
            ['outlet_id', $req->outlet_id],
            ['product_id', $req->product_id],
            ['product_variance_id', $req->product_variance_id]
        ])->first();
        if (!$data)
            return response()->make('', 204);
        $data->additional_price = $req->additional_price;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!'
        ]);
    }

    // delete
    public function delete(Request $req)
    {
        $data = ProductXProductVariance::where([
            ['product_id', $req->has('product_id') ? $req->product_id : 0],
            ['product_variance_id', $req->has('product_variance_id') ? $req->product_variance_id : 0]
        ]);
        if (!$data)
            return response()->make('', 204);
        $data->forceDelete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }
}
